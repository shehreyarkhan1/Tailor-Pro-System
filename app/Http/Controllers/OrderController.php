<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Staff;
use App\Models\StyleCategory;
use App\Models\StyleOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['customer', 'assignedStaff'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$request->search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    // create() method ko is se replace karain:
    public function create(Request $request)
    {
        $customers = Customer::with(['measurements' => fn ($q) => $q->latest()])->orderBy('name')->get();
        $staff = Staff::where('is_active', true)->orderBy('name')->get();
        $styleCategories = StyleCategory::where('is_active', true)
            ->with('activeOptions')
            ->orderBy('sort_order')
            ->get();
        $selectedCustomer = $request->customer_id ? $customers->firstWhere('id', (int) $request->customer_id) : null;

        return view('orders.create', compact('customers', 'staff', 'styleCategories', 'selectedCustomer'));
    }

    // store() method ko is se replace karain:
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'measurement_id' => 'nullable|exists:measurements,id',
            'assigned_staff_id' => 'nullable|exists:staff,id',
            'order_date' => 'required|date',
            'delivery_date' => 'required|date|after_or_equal:order_date',
            'priority' => 'required|in:normal,urgent',
            'discount_type' => 'nullable|in:fixed,percent',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'advance_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.fabric_style' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'style_selections' => 'nullable|array',
            'style_selections.*' => 'nullable|integer|exists:style_options,id',
        ]);

        $itemsTotal = collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['unit_price']);

        // Selected style options ka extra_price total mein jorain
        $styleSelections = array_filter($validated['style_selections'] ?? []);
        $styleExtraTotal = $styleSelections
            ? StyleOption::whereIn('id', $styleSelections)->sum('extra_price')
            : 0;

        $discountType = $validated['discount_type'] ?? 'fixed';
        $discountValue = (float) ($validated['discount_value'] ?? 0);
        $taxPercent = (float) ($validated['tax_percent'] ?? 0);
        $totals = Order::calculateTotals($itemsTotal + $styleExtraTotal, $discountType, $discountValue, $taxPercent);

        $order = DB::transaction(function () use ($validated, $discountType, $discountValue, $taxPercent, $totals, $styleSelections) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'measurement_id' => $validated['measurement_id'] ?? null,
                'assigned_staff_id' => $validated['assigned_staff_id'] ?? null,
                'order_date' => $validated['order_date'],
                'delivery_date' => $validated['delivery_date'],
                'status' => 'pending',
                'priority' => $validated['priority'],
                'subtotal' => $totals['subtotal'],
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $totals['discount_amount'],
                'tax_percent' => $taxPercent,
                'tax_amount' => $totals['tax_amount'],
                'total_amount' => $totals['total_amount'],
                'advance_paid' => $validated['advance_paid'] ?? 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create($item);
            }

            // style_selections array shape: [category_id => option_id]
            foreach ($styleSelections as $categoryId => $optionId) {
                $order->styleSelections()->create([
                    'style_category_id' => $categoryId,
                    'style_option_id' => $optionId,
                ]);
            }

            return $order;
        });

        ActivityLog::record('order.created', "Order {$order->order_number} created (Rs. ".number_format($order->total_amount).')', $order);

        return redirect()->route('orders.show', $order)->with('success', 'Order successfully create ho gaya!');
    }

    public function show(Order $order)
    {
        $order->load([
            'customer', 'measurement', 'assignedStaff', 'items', 'invoice',
            'styleSelections.category', 'styleSelections.option',
        ]);
        $staff = Staff::where('is_active', true)->orderBy('name')->get();

        return view('orders.show', compact('order', 'staff'));
    }

    public function jobCard(Order $order)
    {
        $order->load([
            'customer', 'measurement', 'assignedStaff', 'items',
            'styleSelections.category', 'styleSelections.option',
        ]);

        return view('orders.job-card', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['items', 'styleSelections']);
        $customers = Customer::with(['measurements' => fn ($q) => $q->latest()])->orderBy('name')->get();
        $staff = Staff::where('is_active', true)->orderBy('name')->get();
        $styleCategories = StyleCategory::where('is_active', true)
            ->with('activeOptions')
            ->orderBy('sort_order')
            ->get();

        return view('orders.edit', compact('order', 'customers', 'staff', 'styleCategories'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'measurement_id' => 'nullable|exists:measurements,id',
            'assigned_staff_id' => 'nullable|exists:staff,id',
            'order_date' => 'required|date',
            'delivery_date' => 'required|date|after_or_equal:order_date',
            'priority' => 'required|in:normal,urgent',
            'discount_type' => 'nullable|in:fixed,percent',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'advance_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.fabric_style' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'style_selections' => 'nullable|array',
            'style_selections.*' => 'nullable|integer|exists:style_options,id',
        ]);

        $itemsTotal = collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['unit_price']);

        $styleSelections = array_filter($validated['style_selections'] ?? []);
        $styleExtraTotal = $styleSelections
            ? StyleOption::whereIn('id', $styleSelections)->sum('extra_price')
            : 0;

        $discountType = $validated['discount_type'] ?? 'fixed';
        $discountValue = (float) ($validated['discount_value'] ?? 0);
        $taxPercent = (float) ($validated['tax_percent'] ?? 0);
        $totals = Order::calculateTotals($itemsTotal + $styleExtraTotal, $discountType, $discountValue, $taxPercent);

        DB::transaction(function () use ($order, $validated, $discountType, $discountValue, $taxPercent, $totals, $styleSelections) {
            $order->update([
                'customer_id' => $validated['customer_id'],
                'measurement_id' => $validated['measurement_id'] ?? null,
                'assigned_staff_id' => $validated['assigned_staff_id'] ?? null,
                'order_date' => $validated['order_date'],
                'delivery_date' => $validated['delivery_date'],
                'priority' => $validated['priority'],
                'subtotal' => $totals['subtotal'],
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $totals['discount_amount'],
                'tax_percent' => $taxPercent,
                'tax_amount' => $totals['tax_amount'],
                'total_amount' => $totals['total_amount'],
                'advance_paid' => $validated['advance_paid'] ?? 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->delete();
            foreach ($validated['items'] as $item) {
                $order->items()->create($item);
            }

            $order->styleSelections()->delete();
            foreach ($styleSelections as $categoryId => $optionId) {
                $order->styleSelections()->create([
                    'style_category_id' => $categoryId,
                    'style_option_id' => $optionId,
                ]);
            }

            // Sync linked invoice amount & status if an invoice already exists
            $invoice = $order->invoice;
            if ($invoice) {
                $invoice->update(['amount' => $totals['total_amount']]);
                if ($invoice->payments()->exists()) {
                    $invoice->syncPaymentTotals();
                } else {
                    $paidAmount = (float) $invoice->paid_amount;
                    $status = $paidAmount >= $totals['total_amount'] ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
                    $invoice->update(['status' => $status]);
                }
            }
        });

        ActivityLog::record('order.updated', "Order {$order->order_number} updated (Rs. ".number_format($order->fresh()->total_amount).')', $order);

        return redirect()->route('orders.show', $order)->with('success', 'Order successfully update ho gaya!');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,cutting,stitching,finishing,ready,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update($validated);

        ActivityLog::record(
            'order.status_changed',
            "Order {$order->order_number} status changed: ".ucfirst($oldStatus).' → '.ucfirst($validated['status']),
            $order
        );

        return back()->with('success', 'Order status update ho gaya: '.ucfirst($validated['status']));
    }

    public function assignStaff(Request $request, Order $order)
    {
        $validated = $request->validate([
            'assigned_staff_id' => 'nullable|exists:staff,id',
        ]);

        $order->update($validated);
        $staffName = $order->assignedStaff?->name ?? 'Unassigned';

        ActivityLog::record('order.staff_assigned', "Order {$order->order_number} assigned to {$staffName}", $order);

        return back()->with('success', 'The Karigar has assign !');
    }

    public function destroy(Order $order)
    {
        $orderNumber = $order->order_number;
        $order->delete();

        ActivityLog::record('order.deleted', "Order {$orderNumber} deleted");

        return redirect()->route('orders.index')->with('success', 'Order delete kar diya gaya.');
    }
}
