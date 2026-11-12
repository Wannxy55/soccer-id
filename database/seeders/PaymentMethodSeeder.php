<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::truncate();

        // Data Bank
        PaymentMethod::create([
            'name' => 'Bank BCA',
            'account_number' => '8830918239',
            'account_name' => 'Soccer.id Official',
            'type' => 'bank',
        ]);

        PaymentMethod::create([
            'name' => 'Bank Mandiri',
            'account_number' => '137001923874',
            'account_name' => 'Soccer.id Official',
            'type' => 'bank',
        ]);

        // Data E-Wallet
        PaymentMethod::create([
            'name' => 'DANA',
            'account_number' => '081234567890',
            'account_name' => 'Soccer.id Official',
            'type' => 'ewallet',
        ]);

        PaymentMethod::create([
            'name' => 'GoPay',
            'account_number' => '081234567890',
            'account_name' => 'Soccer.id Official',
            'type' => 'ewallet',
        ]);
    }
}