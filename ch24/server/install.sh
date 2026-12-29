# 1. Packages
sudo apt update
sudo apt install nginx mysql-server git unzip composer php8.5-fpm php8.5-cli \
    php8.5-mysql php8.5-mbstring php8.5-xml php8.5-curl php8.5-zip

# 2. Database and its two users
sudo mysql <<'SQL'
CREATE DATABASE campus;
CREATE USER 'campusapp'@'localhost' IDENTIFIED BY 'a-long-random-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON campus.* TO 'campusapp'@'localhost';
CREATE USER 'campus_migrate'@'localhost' IDENTIFIED BY 'a-different-random-password';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES
    ON campus.* TO 'campus_migrate'@'localhost';
SQL
install -m 600 /dev/null "$HOME/.campus-migrate"
nano "$HOME/.campus-migrate"            # migration password only

# 3. Program
sudo install -d -o deploy -g www-data /var/www/campus
git clone https://github.com/asha/campus.git /var/www/campus
cd /var/www/campus
composer install --no-dev --optimize-autoloader
cp .env.example .env
nano .env                               # settings of Table 24.11
php artisan key:generate --force
"$HOME/migrate.sh"

# 4. Rights: the web server may write only in two folders
touch storage/logs/laravel.log
sudo chgrp -R www-data storage bootstrap/cache .env
sudo chmod -R g+w storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod g+s {} +
sudo chmod 640 .env
php artisan optimize

# 5. Web server
sudo cp ~/campus.conf /etc/nginx/sites-available/campus
sudo ln -s /etc/nginx/sites-available/campus /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx

# 6. Queue and scheduled tasks
sudo cp ~/campus-queue.service /etc/systemd/system/
sudo cp ~/campus-cron /etc/cron.d/campus
sudo systemctl enable --now campus-queue
