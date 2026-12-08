# Menjalankan RuteSales di GitHub Codespaces

1. Tunggu sampai setup pertama selesai (sekitar 5–10 menit, hanya sekali). Terminal menampilkan "Setup selesai".
2. Server berjalan otomatis di port 8000.
3. Buka tab **PORTS** → klik kanan port **8000** → **Port Visibility** → **Public**.
4. Salin link `https://...-8000.app.github.dev` dan buka di laptop atau HP.
5. Login: `admin@rutesales.com` / `password` (sales: arif@, nana@, rofi@, ammar@rutesales.com, password sama).

Rute data uji dibuat otomatis untuk tanggal hari ini setiap kali Codespace dibuka.
Setelah selesai, hentikan Codespace (Code → Codespaces → … → Stop codespace) agar kuota tidak habis.

Bila server mati: jalankan `bash .devcontainer/start.sh` di terminal.
