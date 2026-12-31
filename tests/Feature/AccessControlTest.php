<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login for protected routes', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('customers.index'))->assertRedirect(route('login'));
    $this->get(route('orders.index'))->assertRedirect(route('login'));
    $this->get(route('invoices.index'))->assertRedirect(route('login'));
    $this->get(route('reports.index'))->assertRedirect(route('login'));
    $this->get(route('users.index'))->assertRedirect(route('login'));
});

test('staff can view core pages but cannot access manager or admin pages', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $this->actingAs($staff)->get(route('dashboard'))->assertOk();
    $this->actingAs($staff)->get(route('customers.index'))->assertOk();
    $this->actingAs($staff)->get(route('orders.index'))->assertOk();
    $this->actingAs($staff)->get(route('invoices.index'))->assertOk();

    $this->actingAs($staff)->get(route('staff.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');

    $this->actingAs($staff)->get(route('reports.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');

    $this->actingAs($staff)->get(route('users.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');
});

test('manager can access reports and staff but cannot access users management', function () {
    $manager = User::factory()->create(['role' => 'manager']);

    $this->actingAs($manager)->get(route('reports.index'))->assertOk();
    $this->actingAs($manager)->get(route('staff.index'))->assertOk();
    $this->actingAs($manager)->get(route('style-categories.index'))->assertOk();

    $this->actingAs($manager)->get(route('users.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');
});

test('admin can access users management', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get(route('users.index'))->assertOk();
    $this->actingAs($admin)->get(route('reports.index'))->assertOk();
});
