<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Support\Wilayah;
use Illuminate\Database\Seeder;

/**
 * 15 toko kelontong/grosir sungguhan berjarak 1–10 km dari FKIP JPTK UNS Kampus V Pabelan
 * (Jl. A. Yani No. 200, Pabelan, Kartasura; -7.5584716, 110.774457).
 *
 * Nama toko, alamat jalan, dan koordinat diambil dari Google Maps (1 Des 2026).
 * Kode wilayah dicocokkan dengan kelurahan pada alamat Google Maps dan data public/data/wilayah.
 * Nama pemilik dan nomor HP adalah REKAAN untuk data uji, bukan data asli pemilik toko.
 *
 * Jalankan: php artisan db:seed --class=TokoSekitarKampusSeeder
 * Aman dijalankan berulang (toko dengan nama yang sama diperbarui, tidak digandakan).
 */
class TokoSekitarKampusSeeder extends Seeder
{
    private const CATATAN = 'Data uji: nama, alamat, dan koordinat toko dari Google Maps (Des 2026). Nama pemilik dan nomor HP rekaan.';

    public function run(): void
    {
        // [nama toko, jalan, kode kelurahan, lat, lng, pemilik (rekaan), HP (rekaan), jarak dari kampus (km)]
        $stores = [
            ['Toko Cahya 99', 'Jl. Menco 17 No. 8, Perum Nilasari Baru', '33.11.12.2008', -7.5542511, 110.7647929, 'Ibu Sri Lestari', '081200000101', 1.2],
            ['Toko Kelontong Lancar', 'Plus Code FQ3G+7X9', '33.72.01.1011', -7.5468317, 110.7774944, 'Bapak Hadi Santoso', '081200000102', 1.3],
            ['Toko Sembako New Citra', 'Jl. Raya Gawok No. 39, Krasian', '33.11.10.2014', -7.5712148, 110.7715442, 'Ibu Citra Wulandari', '081200000103', 1.5],
            ['Nawa Mart (Warung Madura 24 Jam)', 'Gumpang Lor, Plus Code CQR5+5MH', '33.11.12.2007', -7.5594500, 110.7593453, 'Bapak Moh. Rofiq', '081200000104', 1.7],
            ['Sembako 25 Kasuran', 'Jl. Gajahan No. 12-10, Gatak', '33.13.12.2005', -7.5419594, 110.7617639, 'Bapak Nasir Hidayat', '081200000105', 2.3],
            ['Kelontong Laweyan', 'Jl. Dr. Rajiman No. 574', '33.72.01.1008', -7.5682900, 110.7935706, 'Ibu Wahyu Ningsih', '081200000106', 2.4],
            ['Grosir Sembako Nita', 'Jl. Mangesti Raya No. 88, Dusun II', '33.11.10.2013', -7.5825035, 110.7776342, 'Ibu Nita Rahmawati', '081200000107', 2.7],
            ['Toko Sembako WA Grosir dan Eceran', 'Jl. Arjuna No. 33, Podang', '33.11.09.2013', -7.5761590, 110.7947902, 'Bapak Wahyu Ardiansyah', '081200000108', 3.0],
            ['Toko Beras dan Sembako SW', 'Plus Code FQ9G+C5H', '33.13.12.2008', -7.5315888, 110.7754889, 'Bapak Slamet Widodo', '081200000109', 3.0],
            ['Toko Kelontong Bu Tini', 'Jl. Kutai Barat 6 No. 7', '33.72.05.1012', -7.5467914, 110.8014836, 'Ibu Tini Suharti', '081200000110', 3.3],
            ['Toko Sembako Waluyo', 'Jl. Kresno, Dusun I', '33.11.09.2012', -7.5881202, 110.7870931, 'Bapak Waluyo Prasetyo', '081200000111', 3.6],
            ['Toko Kelontong Sunardi', 'Jl. Srinarendro No. 19, RT 01/RW 04', '33.72.01.1004', -7.5744778, 110.8065006, 'Bapak Sunardi', '081200000112', 4.0],
            ['Toko Rahayu', 'Plus Code FR87+Q45', '33.72.05.1001', -7.5331007, 110.8128584, 'Ibu Rahayu Puspitasari', '081200000113', 5.1],
            ['Toko Sumber Rejeki Sembako', 'Jl. Kranggan No. 8, Dusun I', '33.11.12.2011', -7.5447712, 110.7287540, 'Bapak Joko Riyanto', '081200000114', 5.3],
            ['Toko Sembako Bu Handayani', 'RW III, Plus Code 9QFG+279', '33.11.10.2003', -7.6274685, 110.7757396, 'Ibu Handayani', '081200000115', 7.7],
        ];

        foreach ($stores as [$name, $street, $village, $lat, $lng, $owner, $phone]) {
            $region = Wilayah::resolve(substr($village, 0, 2), substr($village, 0, 5), substr($village, 0, 8), $village);
            if (!$region) {
                throw new \RuntimeException("Kode wilayah {$village} untuk {$name} tidak valid.");
            }

            Store::updateOrCreate(['name' => $name], [
                'owner_name' => $owner,
                'phone' => $phone,
                'street' => $street,
                'province_code' => $region['province']['id'],
                'regency_code' => $region['regency']['id'],
                'district_code' => $region['district']['id'],
                'village_code' => $village,
                'postal_code' => $region['village']['postal_code'],
                'address' => Wilayah::compose($street, $region),
                'area' => $region['district']['name'],
                'latitude' => $lat,
                'longitude' => $lng,
                'status' => 'active',
                'notes' => self::CATATAN,
            ]);
        }
    }
}
