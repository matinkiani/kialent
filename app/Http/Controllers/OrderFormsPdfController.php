<?php

namespace App\Http\Controllers;

use App\Enums\OrderFormType;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderFormsPdfController extends Controller
{
    public function __invoke(Request $request, Order $order): View
    {
        $selected = $request->query('forms', []);

        $forms = collect(is_array($selected) ? $selected : [$selected])
            ->map(fn (mixed $key): ?OrderFormType => is_string($key) ? OrderFormType::tryFrom($key) : null)
            ->filter()
            ->values();

        abort_if($forms->isEmpty(), 422, 'حداقل یک فرم باید انتخاب شده باشد.');

        $deductShipped = $request->boolean('deduct_shipped');

        // items[order_item_id] = تعداد دستِ انتخابی برای همین چاپ.
        $requestedQuantities = collect($request->query('items', []))
            ->filter(fn (mixed $quantity, mixed $orderItemId): bool => is_numeric($orderItemId) && is_numeric($quantity))
            ->mapWithKeys(fn (mixed $quantity, mixed $orderItemId): array => [(int) $orderItemId => max(0, (int) $quantity)])
            ->all();

        $order->loadMissing(['customer', 'orderItems.product', 'orderItems.shipmentItems']);

        $items = $order->orderItems
            ->map(function (OrderItem $item) use ($requestedQuantities, $deductShipped): OrderItem {
                $max = $deductShipped
                    ? max(0, (int) $item->quantity - $item->shippedQuantity())
                    : (int) $item->quantity;

                $quantity = array_key_exists($item->getKey(), $requestedQuantities)
                    ? min($requestedQuantities[$item->getKey()], $max)
                    : $max;

                $clone = clone $item;
                $clone->quantity = $quantity;

                return $clone;
            })
            // اقلام با تعداد صفر در هیچ فرمی نمایش داده نمی‌شوند.
            ->filter(fn (OrderItem $item): bool => (int) $item->quantity > 0)
            ->values();

        $order->setRelation('orderItems', $items);

        return view('pdf.orders.combined', [
            'order' => $order,
            'forms' => $forms,
        ]);
    }
}
