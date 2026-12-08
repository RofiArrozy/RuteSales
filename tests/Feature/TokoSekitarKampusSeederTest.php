<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Support\Wilayah;
use Database\Seeders\TokoSekitarKampusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokoSekitarKampusSeederTest extends TestCase
{
    use RefreshDatabase;

    private const KAMPUS = [-7.5584716, 110.774457];

    private function km(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(sqrt($a));
    }

    public function test_seeds_15_consistent_stores_within_1_to_10_km_of_campus(): void
    {
        $this->seed(TokoSekitarKampusSeeder::class);
        $this->seed(TokoSekitarKampusSeeder::class); // idempoten: tidak menggandakan

        $stores = Store::all();
        $this->assertCount(15, $stores);

        foreach ($stores as $s) {
            $d = $this->km(self::KAMPUS[0], self::KAMPUS[1], (float) $s->latitude, (float) $s->longitude);
            $this->assertTrue($d >= 1 && $d <= 10, "{$s->name} berjarak {$d} km");

            $region = Wilayah::resolve($s->province_code, $s->regency_code, $s->district_code, $s->village_code);
            $this->assertNotNull($region, "Wilayah {$s->name} tidak konsisten");

            // Koordinat toko harus dekat pusat kelurahannya (bukan kelurahan yang salah).
            $toCentroid = $this->km((float) $s->latitude, (float) $s->longitude, $region['village']['lat'], $region['village']['lng']);
            $this->assertLessThan(1.5, $toCentroid, "{$s->name} jauh dari pusat kelurahan {$region['village']['name']}");

            $this->assertStringContainsString($s->postal_code, $s->address);
            $this->assertNotSame('', Wilayah::cleanStreet($s->street, $region));
        }
    }
}
