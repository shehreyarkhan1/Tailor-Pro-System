<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Staff;
use App\Models\StyleCategory;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(public OrderService $orderService) {}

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

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->create($request->validated());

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

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $this->orderService->update($order, $request->validated());

        return redirect()->route('orders.show', $order)->with('success', 'Order successfully update ho gaya!');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $status = $request->validated('status');
        $this->orderService->updateStatus($order, $status);

        return back()->with('success', 'Order status update ho gaya: '.ucfirst($status));
    }

    public function assignStaff(Request $request, Order $order)
    {
        $validated = $request->validate([
            'assigned_staff_id' => 'nullable|exists:staff,id',
        ]);

        $this->orderService->assignStaff($order, $validated['assigned_staff_id'] ?? null);

        return back()->with('success', 'The Karigar has assign !');
    }

    public function destroy(Order $order)
    {
        $this->orderService->delete($order);

        return redirect()->route('orders.index')->with('success', 'Order delete kar diya gaya.');
    }
}
