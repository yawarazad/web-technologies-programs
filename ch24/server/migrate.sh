#!/usr/bin/env bash
set -euo pipefail
cd /var/www/campus
export DB_USERNAME=campus_migrate
DB_PASSWORD=$(<"$HOME/.campus-migrate")
export DB_PASSWORD
export APP_CONFIG_CACHE="$HOME/.campus-uncached.php"
php artisan migrate --force
