<?php

namespace Tests\Feature;

use App\Models\Sales;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileNavTest extends TestCase
{
    use RefreshDatabase;

    private function bottomNav(string $html): string
    {
        $start = strpos($html, '<!-- Mobile Bottom Navigation Bar -->');
        $this->assertNotFalse($start);

        return substr($html, $start, strpos($html, '<script>', $start) - $start);
    }

    public function test_sales_bottom_nav_only_shows_own_tasks_and_logout(): void
    {
        $user = User::factory()->sales()->create();
        Sales::factory()->create(['user_id' => $user->id, 'status' => 'active']);

        $nav = $this->bottomNav($this->actingAs($user)->get(route('my-visits.index'))->assertOk()->getContent());

        $this->assertStringContainsString('Tugas Saya', $nav);
        $this->assertStringContainsString('Keluar', $nav);
        $this->assertStringNotContainsString(route('rute.index'), $nav);
        $this->assertStringNotContainsString(route('stores.index'), $nav);
        $this->assertStringNotContainsString(route('sales.index'), $nav);
    }

    public function test_admin_bottom_nav_keeps_admin_menus(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $nav = $this->bottomNav($this->actingAs($admin)->get(route('dashboard'))->assertOk()->getContent());

        foreach (['dashboard', 'rute.index', 'stores.index', 'sales.index'] as $r) {
            $this->assertStringContainsString(route($r), $nav);
        }
        $this->assertStringNotContainsString('Tugas Saya', $nav);
    }

    public function test_mobile_header_menu_has_logout_for_admin_and_sales(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $sales = User::factory()->sales()->create();
        Sales::factory()->create(['user_id' => $sales->id, 'status' => 'active']);

        foreach ([[$admin, 'dashboard'], [$sales, 'my-visits.index']] as [$user, $page]) {
            $html = $this->actingAs($user)->get(route($page))->assertOk()->getContent();
            $start = strpos($html, '<!-- Mobile Dropdown Menu -->');
            $menu = substr($html, $start, strpos($html, '</header>', $start) - $start);
            $this->assertStringContainsString('action="'.route('logout').'"', $menu);
            $this->assertStringContainsString('Keluar', $menu);
        }
    }
}
