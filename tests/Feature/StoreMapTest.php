<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreMapTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_table_is_default_and_has_toggle_to_map(): void
    {
        Store::factory()->create(['name' => 'Toko Satu']);

        $res = $this->actingAs($this->admin)->get(route('stores.index'));
        $res->assertOk()->assertViewHas('view', 'table')->assertSee('Toko Satu');
        $res->assertSee(route('stores.index', ['view' => 'map']), false);
        $res->assertDontSee('Peta Sebaran Toko');
    }

    public function test_map_shows_all_filtered_stores_without_pagination(): void
    {
        Store::factory()->count(14)->create(['area' => 'Kartasura', 'status' => 'active']);
        Store::factory()->count(3)->create(['area' => 'Laweyan', 'status' => 'active']);

        $res = $this->actingAs($this->admin)->get(route('stores.index', ['view' => 'map']));
        $res->assertOk()->assertViewHas('view', 'map')->assertSee('Peta Sebaran Toko');
        $this->assertCount(17, $res->viewData('mapStores')); // tabel hanya 10 per halaman

        $res = $this->actingAs($this->admin)->get(route('stores.index', ['view' => 'map', 'area' => 'Laweyan']));
        $this->assertCount(3, $res->viewData('mapStores'));
        // Filter tetap mempertahankan mode peta.
        $res->assertSee('<input type="hidden" name="view" value="map">', false);
    }

    public function test_map_distinguishes_status_and_lists_stores_without_coordinates(): void
    {
        Store::factory()->create(['name' => 'Toko Aktif', 'status' => 'active']);
        Store::factory()->inactive()->create(['name' => 'Toko Mati']);
        $noCoord = Store::factory()->create(['name' => 'Toko Tanpa Titik', 'latitude' => null, 'longitude' => null]);

        $res = $this->actingAs($this->admin)->get(route('stores.index', ['view' => 'map']));
        $res->assertOk()
            ->assertSee('2 toko tampil di peta (1 aktif, 1 nonaktif)')
            ->assertSee('1 toko belum punya koordinat')
            ->assertSee(route('stores.edit', $noCoord->id), false);
    }

    public function test_store_names_are_safely_encoded_in_map_data(): void
    {
        Store::factory()->create(['name' => '</script><script>alert(1)</script>']);

        $html = $this->actingAs($this->admin)->get(route('stores.index', ['view' => 'map']))->getContent();
        $this->assertStringNotContainsString('</script><script>alert(1)', $html);
    }

    public function test_sales_cannot_open_store_map(): void
    {
        $sales = User::factory()->sales()->create();
        $this->actingAs($sales)->get(route('stores.index', ['view' => 'map']))->assertRedirect(route('my-visits.index'));
    }
}
