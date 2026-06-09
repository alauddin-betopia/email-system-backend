<?php

namespace Database\Seeders;

use App\Models\Device;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\FirebaseService;

class BoothAndDeviceSeeder extends Seeder
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function run(): void
    {
        // --- Step 1: Create 10 Booths ---
        $booths = [];
        for ($i = 1; $i <= 10; $i++) {
            $booths[] = [
                'code' => 'BOOTH-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'uuid' => (string) Str::uuid(),
                'name' => "Polling Booth {$i}",
                'location' => "Zone " . rand(1, 5) . ", Area " . rand(10, 50),
                'created_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }
        DB::table('booths')->insert($booths);

        // // --- Step 2: Create 10 Devices ---
        // $devices = [];
        // for ($i = 1; $i <= 10; $i++) {
        //     $devices[] = [
        //         'code' => 'DEV-' . strtoupper(Str::random(6)),
        //         'uuid' => (string) Str::uuid(),
        //         'hostname' => "Device-{$i}",
        //         'ip_address' => "192.168.10." . rand(10, 200),
        //         'mac_address' => strtoupper(implode(':', str_split(Str::random(12), 2))),
        //         'device_type' => ['Tablet', 'Laptop', 'Server', 'Phone'][rand(0, 3)],
        //         'operating_system' => ['Android 12', 'Windows 11', 'Ubuntu 22.04', 'iOS 17'][rand(0, 3)],
        //         'firebase_id' => 'firebase_' . Str::random(10),
        //         'status' => 'active',
        //         'remarks' => 'Auto-generated for testing',
        //         'created_by' => 1,
        //         'created_at' => Carbon::now(),
        //         'updated_at' => Carbon::now(),
        //     ];
        // }
        // DB::table('devices')->insert($devices);

        // // --- Step 3: Link Booths and Devices ---
        // $boothDeviceMappings = [];
        // $boothIds = DB::table('booths')->pluck('id')->toArray();
        // $deviceIds = DB::table('devices')->pluck('id')->toArray();

        // foreach ($boothIds as $index => $boothId) {
        //     $deviceId = $deviceIds[$index] ?? $deviceIds[array_rand($deviceIds)];
        //     $boothDeviceMappings[] = [
        //         'code' => 'LINK-' . strtoupper(Str::random(6)),
        //         'uuid' => (string) Str::uuid(),
        //         'booth_id' => $boothId,
        //         'device_id' => $deviceId,
        //         'note' => 'Device assigned to booth',
        //         'created_by' => 1,
        //         'created_at' => Carbon::now(),
        //         'updated_at' => Carbon::now(),
        //     ];
        // }

        // DB::table('booth_devices')->insert($boothDeviceMappings);


        //     if(env('APP_ENV') == 'local') {   
        //         $this->removeAllDevicesStaging();             
        //     }
        //     if(env('APP_ENV') == 'production') {                
        //         $this->removeAllDevicesProduction();             
        //     }
        // // --- Step 4: Sync All Devices to Firebase ---
        // Device::with('booths')->get()->each(function ($device) {
        //     if(env('APP_ENV') == 'local') {   
        //         $this->syncDeviceStaging($device);
        //     }
        //     if(env('APP_ENV') == 'production') {                
        //         $this->syncDeviceProduction($device);
        //     }
        // });        

    }

    /**
     * Sync a single device with Firebase.
     */
    protected function syncDeviceStaging(Device $device): void
    {

        try {
            $db = $this->firebaseService->getDatabase();
            $reference = $db->getReference('staging/devices/' . $device->mac_address);

            $booths = $device->booths->map(function ($booth) {
                return [
                    'id' => $booth->id,
                    'code' => $booth->code,
                    'name' => $booth->name,
                    'location' => $booth->location,
                    'created_by' => $booth->created_by,
                    'created_at' => $booth->created_at?->toDateTimeString(),
                    'updated_at' => $booth->updated_at?->toDateTimeString(),
                    'pivot' => [
                        'device_id' => $booth->pivot->device_id,
                        'booth_id' => $booth->pivot->booth_id,
                        'code' => $booth->pivot->code,
                        'uuid' => $booth->pivot->uuid,
                        'note' => $booth->pivot->note,
                        'created_at' => $booth->pivot->created_at?->toDateTimeString(),
                        'updated_at' => $booth->pivot->updated_at?->toDateTimeString(),
                    ],
                ];
            })->values();

            $reference->update([
                'id' => $device->id,
                'code' => $device->code,
                'hostname' => $device->hostname,
                'ip_address' => $device->ip_address,
                'mac_address' => $device->mac_address,
                'device_type' => $device->device_type,
                'operating_system' => $device->operating_system,
                'firebase_id' => $device->firebase_id,
                'status' => $device->status,
                'lock_status' => $device->lock_status ?? false,
                'remarks' => $device->remarks,
                'created_by' => $device->created_by,
                'created_at' => $device->created_at?->toDateTimeString(),
                'updated_at' => $device->updated_at?->toDateTimeString(),
                'booths' => $booths,
                'wrong_attempts' => 0

            ]);

            \Log::info("✅ Synced device {$device->hostname} ({$device->uuid}) to Firebase");
        } catch (\Throwable $e) {
            \Log::error("❌ Failed to sync device to Firebase: {$e->getMessage()}", [
                'device_id' => $device->id,
            ]);
        }
    }
    
    protected function syncDeviceProduction(Device $device): void
    {

        try {
            $db = $this->firebaseService->getDatabase();
            $reference = $db->getReference('production/devices/' . $device->mac_address);

            $booths = $device->booths->map(function ($booth) {
                return [
                    'id' => $booth->id,
                    'code' => $booth->code,
                    'name' => $booth->name,
                    'location' => $booth->location,
                    'created_by' => $booth->created_by,
                    'created_at' => $booth->created_at?->toDateTimeString(),
                    'updated_at' => $booth->updated_at?->toDateTimeString(),
                    'pivot' => [
                        'device_id' => $booth->pivot->device_id,
                        'booth_id' => $booth->pivot->booth_id,
                        'code' => $booth->pivot->code,
                        'uuid' => $booth->pivot->uuid,
                        'note' => $booth->pivot->note,
                        'created_at' => $booth->pivot->created_at?->toDateTimeString(),
                        'updated_at' => $booth->pivot->updated_at?->toDateTimeString(),
                    ],
                ];
            })->values();

            $reference->update([
                'id' => $device->id,
                'code' => $device->code,
                'hostname' => $device->hostname,
                'ip_address' => $device->ip_address,
                'mac_address' => $device->mac_address,
                'device_type' => $device->device_type,
                'operating_system' => $device->operating_system,
                'firebase_id' => $device->firebase_id,
                'status' => $device->status,
                'lock_status' => $device->lock_status ?? false,
                'remarks' => $device->remarks,
                'created_by' => $device->created_by,
                'created_at' => $device->created_at?->toDateTimeString(),
                'updated_at' => $device->updated_at?->toDateTimeString(),
                'booths' => $booths,
                'wrong_attempts' => 0

            ]);

            \Log::info("✅ Synced device {$device->hostname} ({$device->uuid}) to Firebase");
        } catch (\Throwable $e) {
            \Log::error("❌ Failed to sync device to Firebase: {$e->getMessage()}", [
                'device_id' => $device->id,
            ]);
        }
    }
    
    public function removeAllDevicesStaging(): void
    {
        try {
            $db = $this->firebaseService->getDatabase();

            // Remove the entire 'devices' node from Firebase
            $db->getReference('staging/devices')->remove();

            \Log::info('✅ All devices removed from Firebase successfully.');
        } catch (\Throwable $e) {
            \Log::error('❌ Failed to remove all devices from Firebase: ' . $e->getMessage());
        }
    }
    public function removeAllDevicesProduction(): void
    {
        try {
            $db = $this->firebaseService->getDatabase();

            // Remove the entire 'devices' node from Firebase
            $db->getReference('production/devices')->remove();

            \Log::info('✅ All devices removed from Firebase successfully.');
        } catch (\Throwable $e) {
            \Log::error('❌ Failed to remove all devices from Firebase: ' . $e->getMessage());
        }
    }

    
}