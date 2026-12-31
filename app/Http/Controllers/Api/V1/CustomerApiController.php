<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\StoreMeasurementRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Resources\MeasurementResource;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerApiController extends Controller
{
    public function __construct(public CustomerService $customerService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $customers = Customer::withCount('orders')
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('name', 'like', "%{$request->search}%")
                        ->orWhere('phone', 'like', "%{$request->search}%")
                        ->orWhere('customer_code', 'like', "%{$request->search}%");
                });
            })
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return CustomerResource::collection($customers);
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = $this->customerService->create($request->validated());

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Customer $customer): CustomerResource
    {
        $customer->load(['measurements' => fn ($q) => $q->latest(), 'orders' => fn ($q) => $q->latest()]);

        return new CustomerResource($customer);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): CustomerResource
    {
        $updated = $this->customerService->update($customer, $request->validated());

        return new CustomerResource($updated);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $this->customerService->delete($customer);

        return response()->json(['message' => 'Customer deleted successfully.']);
    }

    public function storeMeasurement(StoreMeasurementRequest $request, Customer $customer): JsonResponse
    {
        $measurement = $this->customerService->addMeasurement($customer, $request->validated());

        return (new MeasurementResource($measurement))
            ->response()
            ->setStatusCode(201);
    }
}
