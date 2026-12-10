<?php

use App\Livewire\DashboardAnalytics;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

test('guest tidak dapat mengakses dashboard analitik', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('user biasa dapat mengakses dashboard dan filter multi-dimensi tetapi diblokir dari tab admin', function () {
    $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
    $user = User::factory()->create();
    $user->assignRole($userRole);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();

    Livewire::actingAs($user)
        ->test(DashboardAnalytics::class)
        ->set('dateRange', '7d')
        ->assertSet('dateRange', '7d')
        ->call('setTab', 'anomaly')
        ->assertForbidden();
});

test('administrator dapat mengakses seluruh tab termasuk deteksi anomali dan simulasi what-if', function () {
    $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    Livewire::actingAs($admin)
        ->test(DashboardAnalytics::class)
        ->call('setTab', 'anomaly')
        ->assertSet('activeTab', 'anomaly')
        ->set('whatIfGrowth', 50)
        ->assertSet('whatIfGrowth', 50);
});

test('endpoint restful api analytics mengembalikan payload json terstandar', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/api/v1/analytics/summary')
        ->assertOk()
        ->assertJsonStructure([
            'status',
            'filters',
            'data' => [
                'total_traffic',
                'delivered',
                'failed',
                'unique_msisdn',
                'delivery_rate',
                'failure_rate',
            ],
        ]);
});