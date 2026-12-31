<?php

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\StyleCategory;
use App\Models\StyleOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('creating and updating an order calculates style extras and syncs linked invoice', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = Customer::create([
        'customer_code' => Customer::generateCode(),
        'name' => 'Tariq Afridi',
        'phone' => '0300-1112233',
        'gender' => 'male',
    ]);

    $category = StyleCategory::create([
        'name' => 'Collar',
        'code' => 'collar',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $option = StyleOption::create([
        'style_category_id' => $category->id,
        'name' => 'Peshawari Collar',
        'code' => 'peshawari',
        'extra_price' => 300,
        'sort_order' => 1,
        'is_active' => true,
    ]);

    // Create order: item (2 * 2500 = 5000) + style (300) = 5300
    $this->actingAs($admin)->post(route('orders.store'), [
        'customer_id' => $customer->id,
        'order_date' => now()->toDateString(),
        'delivery_date' => now()->addDays(5)->toDateString(),
        'priority' => 'normal',
        'advance_paid' => 2000,
        'items' => [
            ['item_name' => 'Shalwar Qameez', 'fabric_style' => 'Cotton', 'quantity' => 2, 'unit_price' => 2500],
        ],
        'style_selections' => [$category->id => $option->id],
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect((float) $order->total_amount)->toBe(5300.0);

    // Create invoice
    $this->actingAs($admin)->post(route('invoices.store', $order), [
        'amount' => 5300,
        'paid_amount' => 2000,
        'issue_date' => now()->toDateString(),
    ])->assertRedirect();

    $invoice = Invoice::firstOrFail();
    expect($invoice->status)->toBe('partial');

    // Duplicate invoice redirects to existing invoice
    $this->actingAs($admin)->get(route('invoices.create', $order))
        ->assertRedirect(route('invoices.show', $invoice));

    // Update order total to 2000 -> invoice syncs to paid (paid_amount 2000 >= amount 2000)
    $this->actingAs($admin)->put(route('orders.update', $order), [
        'customer_id' => $customer->id,
        'order_date' => now()->toDateString(),
        'delivery_date' => now()->addDays(7)->toDateString(),
        'priority' => 'urgent',
        'advance_paid' => 2000,
        'items' => [
            ['item_name' => 'Kurta', 'fabric_style' => 'Linen', 'quantity' => 1, 'unit_price' => 2000],
        ],
        'style_selections' => [],
    ])->assertRedirect(route('orders.show', $order));

    expect((float) $order->fresh()->total_amount)->toBe(2000.0)
        ->and((float) $invoice->fresh()->amount)->toBe(2000.0)
        ->and($invoice->fresh()->status)->toBe('paid');

    // Job card and thermal receipt render cleanly
    $this->actingAs($admin)->get(route('orders.job-card', $order))->assertOk();
    $this->actingAs($admin)->get(route('invoices.receipt', $invoice))->assertOk();
});

test('invoices can be searched and filtered and reports page loads', function () {
    $manager = User::factory()->create(['role' => 'manager']);
    $customer = Customer::create([
        'customer_code' => Customer::generateCode(),
        'name' => 'Hamza Shinwari',
        'phone' => '0300-4445566',
        'gender' => 'male',
    ]);
    $order = Order::create([
        'order_number' => Order::generateOrderNumber(),
        'customer_id' => $customer->id,
        'order_date' => now()->toDateString(),
        'delivery_date' => now()->addDays(3)->toDateString(),
        'status' => 'pending',
        'priority' => 'normal',
        'total_amount' => 4000,
        'advance_paid' => 1000,
    ]);
    $invoice = Invoice::create([
        'invoice_number' => Invoice::generateInvoiceNumber(),
        'order_id' => $order->id,
        'amount' => 4000,
        'paid_amount' => 1000,
        'status' => 'partial',
        'issue_date' => now()->toDateString(),
    ]);

    $this->actingAs($manager)
        ->get(route('invoices.index', ['search' => 'Hamza', 'status' => 'partial']))
        ->assertOk()
        ->assertSee($invoice->invoice_number);

    $this->actingAs($manager)
        ->get(route('reports.index'))
        ->assertOk()
        ->assertSee('Hamza Shinwari');
});
