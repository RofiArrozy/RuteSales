<?php

namespace Database\Seeders;

use App\Models\Sales;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun admin dan 4 sales anggota kelompok RuteSales.
 *
 * - Akun baru dibuat dengan password: password (segera ganti bila dipakai di luar uji coba).
 * - Akun yang sudah ada TIDAK diubah (password dan data lain tetap), hanya profil sales yang belum ada dilengkapi.
 * - Nomor HP di sini adalah nomor rekaan, bukan nomor pribadi anggota, karena file ini ikut masuk repo GitHub.
 *
 * Jalankan: php artisan db:seed --class=AkunTimSeeder
 */
class AkunTimSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@rutesales.com'], [
            'name' => 'Administrator Utama',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081200000001',
            'employee_code' => 'ADM-001',
            'is_active' => true,
        ]);

        // [nama, email, kode pegawai, HP (rekaan)]
        $team = [
            ["Rofi' Arrozy As-salimi", 'rofi@rutesales.com', 'SLS-001', '081200000011'],
            ['Arif Nur Hidayah', 'arif@rutesales.com', 'SLS-002', '081200000012'],
            ['Ammar Rozan Annafi', 'ammar@rutesales.com', 'SLS-003', '081200000013'],
            ['Uswatun Chasanah', 'nana@rutesales.com', 'SLS-104', '081200000014'],
        ];

        foreach ($team as [$name, $email, $code, $phone]) {
            $user = User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
                'role' => 'sales',
                'phone' => $phone,
                'employee_code' => $code,
                'is_active' => true,
            ]);

            Sales::firstOrCreate(['user_id' => $user->id], [
                'name' => $user->name,
                'phone' => $user->phone,
                'employee_code' => $user->employee_code,
                'status' => 'active',
            ]);
        }
    }
}
