#!/usr/bin/env bash
# Dijalankan setiap kali Codespace dibuka: buat rute hari ini (bila belum ada) lalu jalankan server.
cd "$(dirname "$0")/.."
php artisan db:seed --class=RuteKunjunganSeeder --force >/dev/null 2>&1 || true
php artisan optimize:clear >/dev/null 2>&1 || true
pkill -f "artisan serve" >/dev/null 2>&1 || true
nohup php artisan serve --host=0.0.0.0 --port=8000 > storage/logs/serve.log 2>&1 &
echo ""
echo "RuteSales berjalan di port 8000."
echo "Buka tab PORTS > klik kanan port 8000 > Port Visibility > Public, lalu salin link-nya."
