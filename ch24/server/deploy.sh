#!/usr/bin/env bash
# Publishes the newest version of the branch main.
set -euo pipefail
umask 002
cd /var/www/campus

git fetch origin main
if [ "$(git rev-parse HEAD)" = "$(git rev-parse origin/main)" ]; then
    echo "Nothing new"
    exit 0
fi

php artisan down --retry=30
"$HOME/backup.sh"
git merge --ff-only origin/main
composer install --no-dev --optimize-autoloader --no-interaction --quiet
"$HOME/migrate.sh"
php artisan optimize
php artisan reload
php artisan up
echo "Published: $(git log -1 --format='%h %s')"
