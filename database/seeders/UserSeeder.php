<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole  = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // 1. Akun Admin (Akses Penuh: Anomaly, Ekspor CSV/PDF, Audit Log, Manajemen User)
        $admin = User::updateOrCreate(
            ['email' => 'admin@tog.co.id'],
            [
                'name'              => 'Administrator TOG',
                'password'          => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);

        // 2. Akun User (Read-Only: Hanya 5 Grafik Analitik Utama)
        $user = User::updateOrCreate(
            ['email' => 'user@tog.co.id'],
            [
                'name'              => 'User Eksekutif',
                'password'          => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $user->syncRoles([$userRole]);

        // Pastikan user pertama (ID 1) menjadi Admin
        if ($firstUser = User::find(1)) {
            $firstUser->syncRoles([$adminRole]);
        }
    }
}