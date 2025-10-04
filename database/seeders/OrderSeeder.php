<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Customer;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        Customer::all()->each(function($customer) {
            $customer->orders()->createMany(
                Order::factory()->count(5)->make()->toArray()
            );
        });
    }
}
