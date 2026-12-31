<?php

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('mobile api login, me, protected endpoints, and logout work with sanctum tokens', function () {
    $admin = User::factory()->create([
        'email' => 'api-admin@example.com',
        'password' => bcrypt('secret123'),
        'role' => 'admin',
    ]);

    // Login
    $loginResponse = $this->postJson('/api/v1/login', [
        'email' => 'api-admin@example.com',
        'password' => 'secret123',
        'device_name' => 'android-test',
    ])->assertOk()
        ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name', 'email', 'role', 'permissions']]);

    $token = $loginResponse->json('token');

    // Authenticated /me
    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('user.email', 'api-admin@example.com');

    // Protected endpoints
    $this->withToken($token)->getJson('/api/v1/customers')->assertOk();
    $this->withToken($token)->getJson('/api/v1/orders')->assertOk();
    $this->withToken($token)->getJson('/api/v1/style-categories')->assertOk();
    $this->withToken($token)->getJson('/api/v1/staff')->assertOk();

    // Logout
    $this->withToken($token)
        ->postJson('/api/v1/logout')
        ->assertOk();
});

test('public order tracking api works without authentication', function () {
    $customer = Customer::create([
        'customer_code' => Customer::generateCode(),
        'name' => 'Public Tracker',
        'phone' => '0300-0001112',
        'gender' => 'male',
    ]);

    $order = Order::create([
        'order_number' => Order::generateOrderNumber(),
        'customer_id' => $customer->id,
        'order_date' => now()->toDateString(),
        'delivery_date' => now()->addDays(4)->toDateString(),
        'status' => 'stitching',
        'priority' => 'normal',
        'total_amount' => 3000,
        'advance_paid' => 1000,
    ]);

    $this->getJson('/api/v1/track/'.$order->tracking_token)
        ->assertOk()
        ->assertJsonPath('data.order_number', $order->order_number)
        ->assertJsonPath('data.status', 'stitching');
});
