<?php

namespace Tests\Feature;

use App\Models\RouteVisit;
use App\Models\Sales;
use App\Models\SalesRoute;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Judul halaman (tab browser dan judul di bilah atas) harus di-escape tepat satu kali:
 * "&" tampil sebagai "&", bukan "&amp;". Dulu judul dengan "&" atau nama berisi tanda kutip
 * ter-escape dua kali sehingga tab menampilkan "Tim Sales &amp; Pengguna".
 */
class PageTitleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function assertSingleEscapedTitle($response, string $expectedTitle): void
    {
        $response->assertOk();
        $html = $response->getContent();
        $escaped = e($expectedTitle);

        $this->assertStringContainsString("<title>{$escaped} - RuteSales</title>", $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);
        $this->assertStringNotContainsString('&amp;#039;', $html);
    }

    public function test_static_title_with_ampersand_is_not_double_escaped(): void
    {
        $this->assertSingleEscapedTitle($this->actingAs($this->admin)->get(route('sales.index')), 'Tim Sales & Pengguna');
        $this->assertSingleEscapedTitle($this->actingAs($this->admin)->get(route('reports.index')), 'Laporan Kunjungan & Omzet');
    }

    public function test_titles_with_names_containing_special_characters(): void
    {
        $store = Store::factory()->create(['name' => "Toko A & B's"]);
        $user = User::factory()->sales()->create(['name' => "Budi & O'Neil"]);

        $this->assertSingleEscapedTitle($this->actingAs($this->admin)->get(route('stores.show', $store)), "Detail Toko: Toko A & B's");
        $this->assertSingleEscapedTitle($this->actingAs($this->admin)->get(route('sales.show', $user)), "Profil Pengguna: Budi & O'Neil");
        $this->assertSingleEscapedTitle($this->actingAs($this->admin)->get(route('sales.edit', $user)), "Edit Pengguna: Budi & O'Neil");
    }

    public function test_checkin_page_title_uses_store_name_once_escaped(): void
    {
        $salesUser = User::factory()->sales()->create();
        $sales = Sales::factory()->create(['user_id' => $salesUser->id, 'status' => 'active']);
        $route = SalesRoute::factory()->create(['sales_id' => $sales->id, 'route_date' => now()->toDateString()]);
        $store = Store::factory()->create(['name' => 'Warung "Bu Sri" & Anak']);
        $visit = RouteVisit::create(['sales_route_id' => $route->id, 'store_id' => $store->id, 'sequence' => 1]);

        $this->assertSingleEscapedTitle($this->actingAs($salesUser)->get(route('my-visits.show', $visit->id)), 'Check-in Kunjungan: Warung "Bu Sri" & Anak');
    }

    public function test_title_never_renders_html_from_data(): void
    {
        $store = Store::factory()->create(['name' => '<script>alert(1)</script>']);

        $html = $this->actingAs($this->admin)->get(route('stores.show', $store))->getContent();
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }
}
