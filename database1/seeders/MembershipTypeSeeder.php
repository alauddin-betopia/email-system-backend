<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\MembershipType;
use Illuminate\Support\Str;
class MembershipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // MembershipType::create([
        //     'code' => 'MEMB-202510-0001',
        //     'uuid' => (string) Str::uuid(),
        //     'name' => 'Default Member',
        //     'fee' => 00.00,
        //     'description' => 'Default membership for annual access.',
        // ]);

        MembershipType::create([
            'code' => 'MEMB-202510-0001',
            'uuid' => (string) Str::uuid(),
            'name' => 'Standard Member',
            'fee' => 30.00,
            'description' => 'One-time payment for lifetime membership.',
        ]);

        MembershipType::create([
            'code' => 'MEMB-202510-0002',
            'uuid' => (string) Str::uuid(),
            'name' => 'Life Member',
            'fee' => 10.00,
            'description' => 'One-time payment for lifetime membership.',
        ]);

    }
}
