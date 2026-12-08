<?php

namespace Database\Seeders;

use App\Models\RouteVisit;
use App\Models\Sales;
use App\Models\SalesRoute;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Rute kunjungan untuk 4 sales kelompok: 15 toko di sekitar Kampus V UNS Pabelan dibagi per wilayah.
 * Urutan toko di tiap rute adalah urutan terpendek dari kampus (dihitung dari koordinat toko).
 *
 * Prasyarat: TokoSekitarKampusSeeder sudah dijalankan, dan akun sales berikut ada:
 * arif@, nana@, rofi@, ammar@rutesales.com.
 *
 * Tanggal rute = hari ini (agar sales bisa langsung check-in). Untuk tanggal lain:
 *   PowerShell: $env:RUTE_TANGGAL='2026-12-02'; php artisan db:seed --class=RuteKunjunganSeeder
 *
 * Aman dijalankan berulang: rute dengan sales, tanggal, dan nama yang sama tidak digandakan.
 * Rute yang sudah ada check-in tidak diubah.
 */
class RuteKunjunganSeeder extends Seeder
{
    private const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function run(): void
    {
        $date = Carbon::parse(env('RUTE_TANGGAL') ?: Carbon::today()->toDateString())->startOfDay();
        $hari = self::HARI[$date->dayOfWeek];

        // [email sales, nama wilayah rute, catatan supervisor, toko berurutan]
        $routes = [
            ['arif@rutesales.com', 'Kartasura–Colomadu', 'Prioritaskan restock kopi sachet. Toko yang tutup dicatat beserta perkiraan buka kembali.', [
                'Nawa Mart (Warung Madura 24 Jam)',
                'Toko Cahya 99',
                'Sembako 25 Kasuran',
                'Toko Sumber Rejeki Sembako',
            ]],
            ['nana@rutesales.com', 'Colomadu–Banjarsari', 'Tawarkan promo mi instan: beli 5 dus gratis 1 dus.', [
                'Toko Kelontong Lancar',
                'Toko Beras dan Sembako SW',
                'Toko Kelontong Bu Tini',
                'Toko Rahayu',
            ]],
            ['rofi@rutesales.com', 'Laweyan–Grogol', 'Kenalkan produk teh botol baru, bawa sampel.', [
                'Kelontong Laweyan',
                'Toko Sembako WA Grosir dan Eceran',
                'Toko Kelontong Sunardi',
            ]],
            ['ammar@rutesales.com', 'Baki–Grogol', 'Tagih konfirmasi pesanan minyak goreng minggu lalu; foto rak produk di tiap toko.', [
                'Toko Sembako New Citra',
                'Grosir Sembako Nita',
                'Toko Sembako Waluyo',
                'Toko Sembako Bu Handayani',
            ]],
        ];

        DB::transaction(function () use ($routes, $date, $hari) {
            foreach ($routes as [$email, $wilayah, $notes, $storeNames]) {
                $sales = Sales::whereHas('user', fn ($q) => $q->where('email', $email))->first();
                if (!$sales) {
                    throw new \RuntimeException("Profil sales untuk {$email} tidak ditemukan.");
                }
                if ($sales->status !== 'active') {
                    throw new \RuntimeException("Sales {$sales->name} nonaktif. Aktifkan dulu lewat Master Sales & User.");
                }

                $stores = Store::whereIn('name', $storeNames)->get()->keyBy('name');
                $missing = array_diff($storeNames, $stores->keys()->all());
                if ($missing) {
                    throw new \RuntimeException('Toko belum ada: ' . implode(', ', $missing) . '. Jalankan TokoSekitarKampusSeeder dulu.');
                }

                $name = "Rute {$wilayah} ({$hari})";
                // whereDate: kolom tanggal bisa tersimpan dengan jam (00:00:00), jadi jangan dicocokkan sebagai teks.
                $route = SalesRoute::where('sales_id', $sales->id)->where('name', $name)
                    ->whereDate('route_date', $date->toDateString())->first()
                    ?? SalesRoute::create([
                        'sales_id' => $sales->id,
                        'route_date' => $date->toDateString(),
                        'name' => $name,
                        'status' => 'planned',
                        'notes' => $notes,
                    ]);

                if ($route->visits()->whereNotNull('checked_in_at')->exists()) {
                    continue; // sudah berjalan: jangan diubah
                }

                $route->update(['notes' => $notes, 'status' => 'planned']);
                $route->visits()->delete();
                foreach (array_values($storeNames) as $i => $name) {
                    RouteVisit::create([
                        'sales_route_id' => $route->id,
                        'store_id' => $stores[$name]->id,
                        'sequence' => $i + 1,
                    ]);
                }
            }
        });
    }
}
