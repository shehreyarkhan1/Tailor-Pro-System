<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\StoreMeasurementRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(public CustomerService $customerService) {}

    public function index(Request $request)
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
            ->paginate(12)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $data = $request->validated();
        $data['is_vip'] = $request->boolean('is_vip');

        $customer = $this->customerService->create($data);

        return redirect()->route('customers.show', $customer)->with('success', 'Customer Created Successfully');
    }

    public function show(Customer $customer)
    {
        $customer->load(['measurements' => fn ($q) => $q->latest(), 'orders' => fn ($q) => $q->latest()]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $data = $request->validated();
        $data['is_vip'] = $request->boolean('is_vip');

        $this->customerService->update($customer, $data);

        return redirect()->route('customers.show', $customer)->with('success', 'Customer Updated Successfully');
    }

    public function destroy(Customer $customer)
    {
        $this->customerService->delete($customer);

        return redirect()->route('customers.index')->with('success', 'Customer Deleted Successfully');
    }

    public function storeMeasurement(StoreMeasurementRequest $request, Customer $customer)
    {
        $this->customerService->addMeasurement($customer, $request->validated());

        return redirect()->route('customers.show', $customer)->with('success', 'Measurement Added Successfully');
    }
}
