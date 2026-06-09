<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use Illuminate\Support\Str;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            ['name' => 'cash'],
            ['name' => 'stripe'],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                [
                    'name' => $method['name'],
                    'is_active' => true,
                ]
            );
        }
    }
}
