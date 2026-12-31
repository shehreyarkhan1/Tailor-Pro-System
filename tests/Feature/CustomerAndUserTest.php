<?php

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('customer whatsapp number is saved on create and update', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post(route('customers.store'), [
        'name' => 'Bilal Khan',
        'phone' => '0300-1234567',
        'whatsapp' => '0301-7654321',
        'gender' => 'male',
        'city' => 'Peshawar',
    ])->assertRedirect();

    $customer = Customer::firstOrFail();
    expect($customer->whatsapp)->toBe('0301-7654321')
        ->and($customer->whatsappUrl('Hello'))->toContain('https://wa.me/923017654321?text=Hello');

    $this->actingAs($admin)->put(route('customers.update', $customer), [
        'name' => 'Bilal Khan Updated',
        'phone' => '0300-1234567',
        'whatsapp' => '0302-9999999',
        'gender' => 'male',
        'city' => 'Mardan',
    ])->assertRedirect(route('customers.show', $customer));

    expect($customer->fresh()->whatsapp)->toBe('0302-9999999');
});

test('admin can update user without changing password and cannot delete self', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $otherUser = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
        'role' => 'staff',
    ]);

    $this->actingAs($admin)->put(route('users.update', $otherUser), [
        'name' => 'A Very Long Updated Staff Name',
        'email' => 'old@example.com',
        'password' => '',
        'password_confirmation' => '',
        'role' => 'manager',
    ])->assertRedirect(route('users.index'));

    $otherUser->refresh();
    expect($otherUser->name)->toBe('A Very Long Updated Staff Name')
        ->and($otherUser->role)->toBe('manager');

    $this->actingAs($admin)->delete(route('users.destroy', $admin))
        ->assertSessionHasErrors('user');

    expect(User::find($admin->id))->not->toBeNull();
});
