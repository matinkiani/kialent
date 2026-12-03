<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderFormType;
use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrderActivities;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Livewire\Component;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $recordTitleAttribute = 'order_number';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'عملیات';

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrderInfolist::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'سفارش‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'سفارش';
    }

    public static function getPluralModelLabel(): string
    {
        return 'سفارش‌ها';
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
            'activities' => ListOrderActivities::route('/{record}/activities'),
        ];
    }

    /**
     * دانلود یک‌جای فرم‌های سفارش؛ مشترک بین صفحه ویرایش و مشاهده.
     *
     * سه لایه کنترل دارد:
     * ۱. انتخاب فرم‌ها
     * ۲. «کم کردن ارسال شده‌ها» که سقفِ قابل چاپ هر قلم را «سفارش − ارسال‌شده» می‌کند
     * ۳. تعداد دستی هر قلم (پیش‌فرض همان سقف است و فقط برای همان پرینت اعمال می‌شود)
     *
     * اقلامی که تعداد چاپشان صفر باشد در فرم‌ها نمایش داده نمی‌شوند.
     */
    public static function downloadFormsAction(): Action
    {
        return Action::make('downloadForms')
            ->label('دانلود فرم‌ها')
            ->icon('heroicon-o-printer')
            ->color('primary')
            ->modalHeading('دانلود فرم‌های سفارش')
            ->modalSubmitActionLabel('دانلود')
            ->modalWidth('5xl')
            ->fillForm(fn (Order $record): array => [
                'forms' => [],
                'deduct_shipped' => false,
                'items' => self::formsItemsState($record, false),
            ])
            ->schema([
                CheckboxList::make('forms')
                    ->label('کدام فرم‌ها را می‌خواهید؟')
                    ->helperText('حداقل یک فرم انتخاب کنید. هر فرم هنگام چاپ، روی صفحه جداگانه قرار می‌گیرد.')
                    ->options(OrderFormType::class)
                    ->columns(2)
                    ->required()
                    ->minItems(1),

                Checkbox::make('deduct_shipped')
                    ->label('کم کردن ارسال شده‌ها')
                    ->helperText('سقف تعداد چاپ هر قلم به «سفارش منهای ارسال‌شده» محدود می‌شود.')
                    ->live()
                    ->default(false)
                    ->afterStateUpdated(function (Set $set, Get $get, ?bool $state): void {
                        $items = $get('items');

                        $set('items', self::clampItemsState(
                            is_array($items) ? $items : [],
                            (bool) $state,
                        ));
                    }),

                Repeater::make('items')
                    ->label('اقلام و تعداد چاپ')
                    ->helperText('تعداد هر قلم را دستی تعیین کنید. مقدار صفر یعنی آن قلم در فرم چاپ نشود.')
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columns(5)
                    ->schema([
                        Hidden::make('order_item_id'),

                        TextInput::make('product_name')
                            ->label('محصول')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpan(2),

                        TextInput::make('ordered_quantity')
                            ->label('تعداد سفارش')
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('دست'),

                        TextInput::make('shipped_quantity')
                            ->label('ارسال‌شده')
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('دست'),

                        TextInput::make('quantity')
                            ->label('تعداد چاپ')
                            ->numeric()
                            ->type('text')
                            ->integer()
                            ->required()
                            ->minValue(0)
                            ->maxValue(fn (Get $get): int => self::formsItemMax($get))
                            ->suffix('دست')
                            ->helperText(fn (Get $get): string => 'حداکثر مجاز: '.number_format(self::formsItemMax($get)).' دست'),
                    ]),
            ])
            ->action(function (array $data, Order $record, Component $livewire): void {
                /** @var array<int, string|OrderFormType> $selectedForms */
                $selectedForms = is_array($data['forms'] ?? null) ? $data['forms'] : [];

                $forms = collect($selectedForms)
                    ->map(fn (string|OrderFormType $form): string => $form instanceof OrderFormType ? $form->value : $form)
                    ->values()
                    ->all();

                // کلیدها شناسه قلم سفارش و مقادیر همان تعداد دستِ انتخابی برای چاپ‌اند.
                $items = collect(is_array($data['items'] ?? null) ? $data['items'] : [])
                    ->filter(fn (mixed $item): bool => is_array($item) && filled($item['order_item_id'] ?? null))
                    ->mapWithKeys(fn (array $item): array => [
                        (int) $item['order_item_id'] => max(0, (int) ($item['quantity'] ?? 0)),
                    ])
                    ->all();

                $url = route('orders.forms.download', [
                    'order' => $record->id,
                    'forms' => $forms,
                    'deduct_shipped' => (int) ($data['deduct_shipped'] ?? false),
                    'items' => $items,
                ]);

                $livewire->js('window.open('.json_encode($url).', "_blank")');
            });
    }

    /**
     * state اولیهٔ لیست اقلام؛ در حالت «کم کردن ارسال شده» مقدار پیش‌فرض
     * همان باقی‌مانده است.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function formsItemsState(Order $order, bool $deductShipped): array
    {
        $order->loadMissing(['orderItems.product', 'orderItems.shipmentItems']);

        $items = [];

        foreach ($order->orderItems as $orderItem) {
            $shipped = $orderItem->shippedQuantity();
            $ordered = (int) $orderItem->quantity;

            $items[(string) str()->uuid()] = [
                'order_item_id' => $orderItem->getKey(),
                'product_name' => $orderItem->product?->name ?? '---',
                'ordered_quantity' => $ordered,
                'shipped_quantity' => $shipped,
                'quantity' => $deductShipped ? max(0, $ordered - $shipped) : $ordered,
            ];
        }

        return $items;
    }

    /**
     * سقف تعداد چاپ یک قلم: «سفارش» یا در حالت کسر ارسال‌شده «سفارش − ارسال‌شده».
     */
    private static function formsItemMax(Get $get): int
    {
        $ordered = (int) $get('ordered_quantity');
        $shipped = (int) $get('shipped_quantity');
        $deductShipped = (bool) $get('../../deduct_shipped');

        return max(0, $deductShipped ? $ordered - $shipped : $ordered);
    }

    /**
     * با تغییر حالت «کم کردن ارسال شده‌ها» مقادیر دستی حفظ می‌شوند و فقط
     * به سقف جدید محدود می‌شوند (مثلاً وقتی سقف کم می‌شود).
     *
     * @param  array<string, array<string, mixed>>  $items
     * @return array<string, array<string, mixed>>
     */
    private static function clampItemsState(array $items, bool $deductShipped): array
    {
        foreach ($items as $uuid => $item) {
            if (! is_array($item)) {
                continue;
            }

            $ordered = (int) ($item['ordered_quantity'] ?? 0);
            $shipped = (int) ($item['shipped_quantity'] ?? 0);
            $max = max(0, $deductShipped ? $ordered - $shipped : $ordered);
            $current = (int) ($item['quantity'] ?? $max);

            $items[$uuid]['quantity'] = min($current, $max);
        }

        return $items;
    }
}
