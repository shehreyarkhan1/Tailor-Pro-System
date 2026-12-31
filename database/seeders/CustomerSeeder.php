<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Malik Zahid Iqbal', 'phone' => '0300-1111111', 'whatsapp' => '0300-1111111', 'gender' => 'male', 'city' => 'Peshawar', 'is_vip' => true, 'address' => 'University Town, Peshawar'],
            ['name' => 'Sana Gul', 'phone' => '0333-2222222', 'whatsapp' => '0333-2222222', 'gender' => 'female', 'city' => 'Mardan', 'address' => 'Bank Road, Mardan'],
            ['name' => 'Haroon Rasheed', 'phone' => '0345-3333333', 'whatsapp' => '0345-3333333', 'gender' => 'male', 'city' => 'Swat', 'address' => 'Mingora Bazar, Swat'],
            ['name' => 'Ayesha Bibi', 'phone' => '0301-4444444', 'whatsapp' => '0301-4444444', 'gender' => 'female', 'city' => 'Peshawar', 'address' => 'Hayatabad Phase 3'],
            ['name' => 'Junaid Afridi', 'phone' => '0312-5555555', 'whatsapp' => '0312-5555555', 'gender' => 'male', 'city' => 'Charsadda'],
            ['name' => 'Fahad Wazir', 'phone' => '0345-6666666', 'whatsapp' => '0345-6666666', 'gender' => 'male', 'city' => 'Peshawar', 'is_vip' => true, 'address' => 'DHA Peshawar'],
            ['name' => 'Bushra Khan', 'phone' => '0301-7777777', 'whatsapp' => '0301-7777777', 'gender' => 'female', 'city' => 'Nowshera'],
            ['name' => 'Kamran Khattak', 'phone' => '0333-8888888', 'whatsapp' => '0333-8888888', 'gender' => 'male', 'city' => 'Kohat'],
            ['name' => 'Zainab Ali', 'phone' => '0311-9990001', 'whatsapp' => '0311-9990001', 'gender' => 'kids', 'city' => 'Peshawar', 'address' => 'Saddar, Peshawar'],
            ['name' => 'Salman Yousafzai', 'phone' => '0302-9990002', 'whatsapp' => '0302-9990002', 'gender' => 'male', 'city' => 'Mardan', 'is_vip' => true, 'address' => 'Sheikh Maltoon Town'],
        ];

        foreach ($customers as $customerData) {
            $existing = Customer::where('phone', $customerData['phone'])->first();

            if ($existing) {
                $existing->update($customerData);
            } else {
                $customerData['customer_code'] = Customer::generateCode();
                Customer::create($customerData);
            }
        }
    }
}
