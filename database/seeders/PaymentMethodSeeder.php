<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = ['cash', 'credit_card', 'debit_card', 'gcash', 'paypal'];
        foreach ($methods as $method) {
            PaymentMethod::create(['method_name' => $method]);
        }
    }
}