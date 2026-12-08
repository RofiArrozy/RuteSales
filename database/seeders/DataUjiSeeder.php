<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Data uji kelompok dalam satu perintah: akun tim -> 15 toko sekitar Kampus V UNS -> rute 4 sales (tanggal hari ini).
 *
 * Database kosong (menghapus SEMUA data lama):
 *   php artisan migrate:fresh
 *   php artisan db:seed --class=DataUjiSeeder
 *
 * Database yang sudah ada (menambah, tidak menggandakan, akun lama tidak diubah):
 *   php artisan db:seed --class=DataUjiSeeder
 */
class DataUjiSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AkunTimSeeder::class,
            TokoSekitarKampusSeeder::class,
            RuteKunjunganSeeder::class,
        ]);
    }
}
