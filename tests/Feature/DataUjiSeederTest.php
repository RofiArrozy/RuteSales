<?php

namespace Tests\Feature;

use App\Models\Sales;
use App\Models\SalesRoute;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\AkunTimSeeder;
use Database\Seeders\DataUjiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DataUjiSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_database_gets_team_accounts_stores_and_routes(): void
    {
        $this->seed(DataUjiSeeder::class);
        $this->seed(DataUjiSeeder::class); // idempoten

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->assertSame(4, User::where('role', 'sales')->count());
        $this->assertSame(4, Sales::where('status', 'active')->count());
        $this->assertSame(15, Store::count());
        $this->assertSame(4, SalesRoute::count());

        // Semua akun bisa login dengan password bawaan.
        foreach (['admin', 'arif', 'nana', 'rofi', 'ammar'] as $n) {
            $this->post(route('login.submit'), ['email' => "{$n}@rutesales.com", 'password' => 'password'])->assertRedirect();
            $this->assertAuthenticated();
            $this->post(route('logout'));
        }
    }

    public function test_existing_accounts_are_not_changed(): void
    {
        $ammar = User::factory()->sales()->create([
            'email' => 'ammar@rutesales.com',
            'password' => Hash::make('rahasia-ammar'),
            'phone' => '089999999999',
        ]);

        $this->seed(AkunTimSeeder::class);

        $ammar->refresh();
        $this->assertTrue(Hash::check('rahasia-ammar', $ammar->password));
        $this->assertSame('089999999999', $ammar->phone);
        $this->assertNotNull(Sales::where('user_id', $ammar->id)->first()); // profil sales dilengkapi
    }
}
