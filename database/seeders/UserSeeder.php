<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password default semua akun: "password"
        User::create(['name' => 'Administrator', 'email' => 'admin@disdukcapil.test',    'password' => 'password', 'role' => UserRole::ADMIN,        'no_hp' => '081200000001']);
        User::create(['name' => 'Kepala Dinas',  'email' => 'kadis@disdukcapil.test',    'password' => 'password', 'role' => UserRole::KEPALA_DINAS]);
        User::create(['name' => 'Petugas Loket A','email' => 'petugas1@disdukcapil.test', 'password' => 'password', 'role' => UserRole::PETUGAS]);
        User::create(['name' => 'Petugas Loket B','email' => 'petugas2@disdukcapil.test', 'password' => 'password', 'role' => UserRole::PETUGAS]);
        User::create(['name' => 'Budi Warga',     'email' => 'warga@example.com',         'password' => 'password', 'role' => UserRole::MASYARAKAT, 'nik' => '3374010101900001']);
    }
}
