<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('devices')->insert([
            [
                'code' => 'DEV-' . strtoupper(Str::random(8)),
                'uuid' => (string) Str::uuid(),
                'hostname' => 'Election-Server-01',
                'ip_address' => '192.168.1.10',
                'mac_address' => '00:1A:2B:3C:4D:5E',
                'device_type' => 'Server',
                'operating_system' => 'Ubuntu 22.04 LTS',
                'firebase_id' => 'firebase_device_001',
                'status' => 'active',
                'remarks' => 'Primary election control server',
                'created_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'code' => 'DEV-' . strtoupper(Str::random(8)),
                'uuid' => (string) Str::uuid(),
                'hostname' => 'Polling-Station-Tablet-01',
                'ip_address' => '192.168.10.45',
                'mac_address' => '00:1B:2C:3D:4E:5F',
                'device_type' => 'Tablet',
                'operating_system' => 'Android 12',
                'firebase_id' => 'firebase_device_002',
                'status' => 'active',
                'remarks' => 'Used at Polling Station A',
                'created_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
