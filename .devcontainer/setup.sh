#!/usr/bin/env bash
# Dijalankan SEKALI saat Codespace dibuat: pasang PHP 8.5 + Composer, siapkan .env, database, dan data uji.
set -euo pipefail
cd "$(dirname "$0")/.."

echo "==> Memasang PHP 8.5"
sudo apt-get update -y
sudo apt-get install -y software-properties-common unzip sqlite3
sudo add-apt-repository -y ppa:ondrej/php
sudo apt-get update -y
sudo apt-get install -y php8.5-cli php8.5-sqlite3 php8.5-mbstring php8.5-xml php8.5-curl php8.5-gd php8.5-zip php8.5-intl php8.5-bcmath
sudo update-alternatives --set php /usr/bin/php8.5 || true

echo "==> Memasang Composer"
if ! command -v composer >/dev/null; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/tmp
  sudo mv /tmp/composer.phar /usr/local/bin/composer
fi

echo "==> Memasang dependensi Laravel"
composer install --no-interaction --prefer-dist --optimize-autoloader

if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi
# Pengaturan demo: tanpa debug bar, SQLite, dan percayai proxy HTTPS Codespaces.
set_env() { if grep -q "^$1=" .env; then sed -i "s|^$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi; }
set_env APP_ENV production
set_env APP_DEBUG false
set_env DEBUGBAR_ENABLED false
set_env DB_CONNECTION sqlite
set_env TRUSTED_PROXIES '*'
sed -i 's|^DB_DATABASE=|# DB_DATABASE=|' .env

touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --class=DataUjiSeeder --force
echo "==> Setup selesai"
