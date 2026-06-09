<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Enums\SettingKey;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $settings = [];

        foreach (SettingKey::cases() as $setting) {
            
            // 1. Build the JSON value blob
            $value = [
                'active_status' => true,
                'option'        => $setting->options(),
                'selected'      => $setting->selected(),
                'metadata'      => [
                    'created_by' => 'admin', 
                    'created_at' => $now->toDateTimeString()
                ],
                'strategy'      => $setting->strategy(),
                'description'   => $setting->description(),
            ];

            // 2. Add dynamic "extras" if needed for specific keys
            if ($setting === SettingKey::SYSTEM_MAINTENANCE) {
                $value['message'] = 'System under maintenance';
            }
            if ($setting === SettingKey::FEATURE_DYNAMIC_PAGE_LOADING) {
                $value['cache_seconds'] = 300;
            }

            // 3. Create the database row
            $settings[] = [
                'scope'       => $setting->scope(),
                'scope_id'    => ($setting->scope() === 'tenant') ? 12 : null, // Scope ID 12 as per your example
                'key'         => $setting->value,
                'value'       => json_encode($value),
                'data_type'   => 'json',
                'description' => $setting->description(),
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        DB::table('settings')->insert($settings);
    }
}

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;
// use Carbon\Carbon;

// class SettingSeeder extends Seeder
// {
//     public function run(): void
//     {
//         $now = Carbon::now();

//         $settings = [
//             // External Voter Registration
//             [
//                 'scope' => 'global',
//                 'scope_id' => null,
//                 'key' => 'external_voter_registration',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         ['key' => 'enabled', 'name' => 'Enabled', 'is_editable' => false],
//                         ['key' => 'disabled', 'name' => 'Disabled', 'is_editable' => true],
//                     ],
//                     'selected' => 'enabled',
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'on_write',
//                     'description' => 'Toggle for external voter registration',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'External voter registration toggle',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // Tables Encryption
//             [
//                 'scope' => 'global',
//                 'scope_id' => null,
//                 'key' => 'tables_encryption',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         [
//                             'key' => 'voter_registrations',
//                             'name' => 'Voter Registrations',
//                             'columns' => ['email', 'phone_number', 'national_id'],
//                             'algorithm' => 'AES-256-GCM',
//                             'is_editable' => true,
//                         ],
//                         [
//                             'key' => 'candidates',
//                             'name' => 'Candidates',
//                             'columns' => null,
//                             'algorithm' => 'AES-256-GCM',
//                             'is_editable' => true,
//                         ],
//                         [
//                             'key' => 'votes',
//                             'name' => 'Votes',
//                             'columns' => null,
//                             'algorithm' => null,
//                             'is_editable' => true,
//                         ],
//                     ],
//                     'selected' => ['voter_registrations', 'candidates'],
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'on_write',
//                     'description' => 'Table-level encryption toggle for sensitive tables',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'Table-level encryption toggle for voting tables',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // System Maintenance
//             [
//                 'scope' => 'global',
//                 'scope_id' => null,
//                 'key' => 'system_maintenance',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         ['key' => 'enabled', 'name' => 'Enabled', 'is_editable' => false],
//                         ['key' => 'disabled', 'name' => 'Disabled', 'is_editable' => true],
//                     ],
//                     'selected' => 'enabled',
//                     'message' => 'System under maintenance',
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'dynamic_load',
//                     'description' => 'Maintenance mode configuration',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'System maintenance toggle',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // User UI Theme (personal preference)
//             [
//                 'scope' => 'global',
//                 'scope_id' => null,
//                 'key' => 'ui_themes',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'selected' => 'dark',
//                     'option' => [
//                         [
//                             'key' => 'dark',
//                             'name' => 'Dark Mode',
//                             'config' => ['primary_color' => '#1E1E1E', 'secondary_color' => '#FF9800', 'font_family' => 'Roboto'],
//                             'is_editable' => false
//                         ],
//                         [
//                             'key' => 'light',
//                             'name' => 'Light Mode',
//                             'config' => ['primary_color' => '#FFFFFF', 'secondary_color' => '#1E90FF', 'font_family' => 'Arial'],
//                             'is_editable' => false
//                         ],
//                         [
//                             'key' => 'solarized',
//                             'name' => 'Solarized',
//                             'config' => ['primary_color' => '#002B36', 'secondary_color' => '#B58900', 'font_family' => 'Ubuntu'],
//                             'is_editable' => true
//                         ],
//                     ],
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'dynamic_load',
//                     'description' => 'UI theme configuration with selectable option',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'Global UI theme settings',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // Tenant External Registration Toggle
//             [
//                 'scope' => 'tenant',
//                 'scope_id' => 12,
//                 'key' => 'auth_external_registration_active_status',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         ['key' => 'enabled', 'name' => 'Enabled', 'is_editable' => false],
//                         ['key' => 'disabled', 'name' => 'Disabled', 'is_editable' => true],
//                     ],
//                     'selected' => 'enabled',
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'dynamic_load',
//                     'description' => 'Toggle for external registration portal',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'Tenant external registration toggle',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // Dynamic Page Loading
//             [
//                 'scope' => 'tenant',
//                 'scope_id' => 12,
//                 'key' => 'feature_dynamic_page_loading',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         ['key' => 'lazy', 'name' => 'Lazy Loading', 'is_editable' => true],
//                         ['key' => 'eager', 'name' => 'Eager Loading', 'is_editable' => true],
//                     ],
//                     'selected' => 'lazy',
//                     'cache_seconds' => 300,
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'dynamic_load',
//                     'description' => 'Dynamic page loading configuration',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'Dynamic page loading configuration',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],

//             // Beta Dashboard Feature Flag
//             [
//                 'scope' => 'global',
//                 'scope_id' => null,
//                 'key' => 'feature_beta_dashboard',
//                 'value' => json_encode([
//                     'active_status' => true,
//                     'option' => [
//                         ['key' => 'enabled', 'name' => 'Enabled', 'is_editable' => false],
//                         ['key' => 'disabled', 'name' => 'Disabled', 'is_editable' => true],
//                     ],
//                     'selected' => 'enabled',
//                     'metadata' => ['created_by' => 'admin', 'created_at' => $now->toDateTimeString()],
//                     'strategy' => 'dynamic_load',
//                     'description' => 'Enable beta dashboard feature flag',
//                 ]),
//                 'data_type' => 'json',
//                 'description' => 'Enable beta dashboard feature flag',
//                 'created_at' => $now,
//                 'updated_at' => $now,
//             ],
//         ];

//         DB::table('settings')->insert($settings);
//     }
// }
