<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Staff;
use App\Models\StyleCategory;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Order::exists()) {
            return;
        }

        $staffIds = Staff::pluck('id');
        $categories = StyleCategory::with('activeOptions')->get();
        $customers = Customer::with('measurements')->get();

        if ($customers->isEmpty() || $staffIds->isEmpty()) {
            return;
        }

        $plan = [
            ['status' => 'delivered', 'priority' => 'normal', 'order_days_ago' => 10, 'delivery_offset' => -3, 'advance' => 2000, 'qty' => 2, 'item' => 'Shalwar Qameez', 'fabric' => 'Wash n Wear'],
            ['status' => 'delivered', 'priority' => 'normal', 'order_days_ago' => 8, 'delivery_offset' => -2, 'advance' => 1500, 'qty' => 1, 'item' => 'Kurta Pajama', 'fabric' => 'Cotton'],
            ['status' => 'ready', 'priority' => 'urgent', 'order_days_ago' => 6, 'delivery_offset' => 1, 'advance' => 1000, 'qty' => 2, 'item' => 'Shalwar Qameez', 'fabric' => 'Boski'],
            ['status' => 'ready', 'priority' => 'normal', 'order_days_ago' => 5, 'delivery_offset' => 0, 'advance' => 1500, 'qty' => 1, 'item' => 'Waistcoat', 'fabric' => 'Karandi'],
            ['status' => 'stitching', 'priority' => 'urgent', 'order_days_ago' => 7, 'delivery_offset' => -2, 'advance' => 1000, 'qty' => 1, 'item' => 'Shalwar Qameez', 'fabric' => 'Cotton'],
            ['status' => 'cutting', 'priority' => 'urgent', 'order_days_ago' => 6, 'delivery_offset' => -1, 'advance' => 500, 'qty' => 2, 'item' => 'Shalwar Qameez', 'fabric' => 'Wash n Wear'],
            ['status' => 'finishing', 'priority' => 'normal', 'order_days_ago' => 4, 'delivery_offset' => 2, 'advance' => 1000, 'qty' => 1, 'item' => 'Shalwar Qameez', 'fabric' => 'Linen'],
            ['status' => 'pending', 'priority' => 'normal', 'order_days_ago' => 2, 'delivery_offset' => 5, 'advance' => 0, 'qty' => 1, 'item' => 'Shalwar Qameez', 'fabric' => 'Cotton'],
            ['status' => 'stitching', 'priority' => 'normal', 'order_days_ago' => 3, 'delivery_offset' => 4, 'advance' => 1000, 'qty' => 2, 'item' => 'Kids Shalwar Qameez', 'fabric' => 'Cotton'],
            ['status' => 'delivered', 'priority' => 'normal', 'order_days_ago' => 9, 'delivery_offset' => -1, 'advance' => 2500, 'qty' => 2, 'item' => 'Shalwar Qameez', 'fabric' => 'Boski'],
        ];

        foreach ($customers as $i => $customer) {
            $config = $plan[$i % count($plan)];
            $measurement = $customer->measurements->first();
            $unitPrice = $config['item'] === 'Kids Shalwar Qameez' ? 1800 : 2500;

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'measurement_id' => $measurement?->id,
                'assigned_staff_id' => $staffIds[$i % $staffIds->count()],
                'order_date' => now()->subDays($config['order_days_ago'])->toDateString(),
                'delivery_date' => now()->addDays($config['delivery_offset'])->toDateString(),
                'status' => $config['status'],
                'priority' => $config['priority'],
                'total_amount' => 0,
                'advance_paid' => $config['advance'],
                'notes' => $config['priority'] === 'urgent' ? 'Customer requested priority finishing.' : null,
            ]);

            $item = $order->items()->create([
                'item_name' => $config['item'],
                'fabric_style' => $config['fabric'],
                'quantity' => $config['qty'],
                'unit_price' => $unitPrice,
            ]);

            $itemsTotal = $item->quantity * $item->unit_price;
            $stylePriceAddOn = 0;

            foreach ($categories as $category) {
                if ($category->activeOptions->isEmpty()) {
                    continue;
                }

                $chosenOption = $category->activeOptions->random();
                $order->styleSelections()->create([
                    'style_category_id' => $category->id,
                    'style_option_id' => $chosenOption->id,
                ]);
                $stylePriceAddOn += (float) $chosenOption->extra_price;
            }

            $order->update(['total_amount' => $itemsTotal + $stylePriceAddOn]);
        }
    }
}
