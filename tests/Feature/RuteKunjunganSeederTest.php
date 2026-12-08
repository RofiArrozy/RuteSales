<?php

namespace Tests\Feature;

use App\Models\Sales;
use App\Models\SalesRoute;
use App\Models\User;
use Database\Seeders\RuteKunjunganSeeder;
use Database\Seeders\TokoSekitarKampusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuteKunjunganSeederTest extends TestCase
{
    use RefreshDatabase;

    private function makeSales(string $email, string $status = 'active'): Sales
    {
        $user = User::factory()->sales()->create(['email' => $email, 'is_active' => true]);

        return Sales::factory()->create(['user_id' => $user->id, 'name' => $user->name, 'status' => $status]);
    }

    public function test_distributes_15_stores_over_4_sales_for_today(): void
    {
        foreach (['arif', 'nana', 'rofi', 'ammar'] as $n) {
            $this->makeSales("{$n}@rutesales.com");
        }
        $this->seed(TokoSekitarKampusSeeder::class);
        $this->seed(RuteKunjunganSeeder::class);
        $this->seed(RuteKunjunganSeeder::class); // idempoten

        $routes = SalesRoute::with('visits')->get();
        $this->assertCount(4, $routes);
        $this->assertSame(15, $routes->sum(fn ($r) => $r->visits->count()));
        $this->assertSame(15, $routes->flatMap->visits->pluck('store_id')->unique()->count());

        foreach ($routes as $r) {
            $this->assertSame(today()->toDateString(), $r->route_date->toDateString());
            $this->assertSame('planned', $r->status);
            $this->assertSame(range(1, $r->visits->count()), $r->visits->sortBy('sequence')->pluck('sequence')->values()->all());
        }

        // Sales benar-benar melihat rutenya di Kunjungan Saya.
        $ammar = User::where('email', 'ammar@rutesales.com')->first();
        $this->actingAs($ammar)->get(route('my-visits.index'))->assertOk()->assertSee('Rute Baki–Grogol');
    }

    public function test_route_with_checkin_is_not_overwritten(): void
    {
        foreach (['arif', 'nana', 'rofi', 'ammar'] as $n) {
            $this->makeSales("{$n}@rutesales.com");
        }
        $this->seed(TokoSekitarKampusSeeder::class);
        $this->seed(RuteKunjunganSeeder::class);

        $visit = SalesRoute::where('name', 'like', 'Rute Baki%')->first()->visits()->orderBy('sequence')->first();
        $visit->update(['result' => 'successful', 'checked_in_at' => now()]);

        $this->seed(RuteKunjunganSeeder::class);
        $this->assertSame('successful', $visit->fresh()->result);
    }

    public function test_fails_clearly_when_sales_inactive(): void
    {
        foreach (['arif', 'nana', 'rofi'] as $n) {
            $this->makeSales("{$n}@rutesales.com");
        }
        $this->makeSales('ammar@rutesales.com', 'inactive');
        $this->seed(TokoSekitarKampusSeeder::class);

        $this->expectExceptionMessage('nonaktif');
        $this->seed(RuteKunjunganSeeder::class);
    }
}
