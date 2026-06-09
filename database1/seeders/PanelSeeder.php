<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Panel;
use Illuminate\Support\Str;
class PanelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Panel::create([
            'code' => 'PANEL-202510-0001',
            'uuid' => (string) Str::uuid(),
            'name' => 'Panel A',
            'contact_person' => 'Alice Johnson',
            'contact_email' => 'alice.j@centralpanel.com',
            'contact_phone' => '+1234567890',
        ]);

        Panel::create([
            'code' => 'PANEL-202510-0002',
            'uuid' => (string) Str::uuid(),
            'name' => 'Panel B',
            'contact_person' => 'Bob Williams',
            'contact_email' => 'bob.w@northpanel.com',
            'contact_phone' => '+1987654321',
        ]);
    }
}
