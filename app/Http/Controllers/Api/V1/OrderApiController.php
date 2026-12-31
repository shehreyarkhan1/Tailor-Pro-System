<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderApiController extends Controller
{
    public function __construct(public OrderService $orderService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = Order::with(['customer', 'assignedStaff', 'items'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$request->search}%"));
            })
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->create($request->validated());
        $order->load(['customer', 'measurement', 'assignedStaff', 'items', 'styleSelections.category', 'styleSelections.option']);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Order $order): OrderResource
    {
        $order->load([
            'customer', 'measurement', 'assignedStaff', 'items', 'invoice',
            'styleSelections.category', 'styleSelections.option',
        ]);

        return new OrderResource($order);
    }

    public function update(UpdateOrderRequest $request, Order $order): OrderResource
    {
        $updated = $this->orderService->update($order, $request->validated());
        $updated->load(['customer', 'measurement', 'assignedStaff', 'items', 'styleSelections.category', 'styleSelections.option', 'invoice']);

        return new OrderResource($updated);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): OrderResource
    {
        $updated = $this->orderService->updateStatus($order, $request->validated('status'));

        return new OrderResource($updated);
    }

    public function assignStaff(Request $request, Order $order): OrderResource
    {
        $validated = $request->validate([
            'assigned_staff_id' => ['nullable', 'exists:staff,id'],
        ]);

        $updated = $this->orderService->assignStaff($order, $validated['assigned_staff_id'] ?? null);

        return new OrderResource($updated);
    }

    public function destroy(Order $order): JsonResponse
    {
        $this->orderService->delete($order);

        return response()->json(['message' => 'Order deleted successfully.']);
    }
}
