#!/bin/sh
set -e

cd /opt/kialent

git fetch --prune origin
git reset --hard origin/main

docker compose -f compose.yml -f compose.prod.yml up -d --build

# The nginx config is bind-mounted as a single file; git pull replaces the inode,
# so the running container keeps reading the old file. Recreate nginx to load it.
docker compose -f compose.yml -f compose.prod.yml up -d --force-recreate --no-deps nginx

docker image prune -f

echo "deploy finished: $(git log --oneline -1)"