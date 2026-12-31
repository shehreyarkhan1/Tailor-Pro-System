<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Measurement;

class CustomerService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Customer
    {
        $data['customer_code'] = Customer::generateCode();
        $data['is_vip'] = (bool) ($data['is_vip'] ?? false);

        return Customer::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Customer $customer, array $data): Customer
    {
        $data['is_vip'] = (bool) ($data['is_vip'] ?? false);
        $customer->update($data);

        return $customer->fresh();
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function addMeasurement(Customer $customer, array $data): Measurement
    {
        return $customer->measurements()->create($data);
    }
}
