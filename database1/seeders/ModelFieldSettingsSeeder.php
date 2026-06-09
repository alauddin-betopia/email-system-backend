<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModelFieldSettingsSeeder extends Seeder
{
    public function run()
    {
        $tables = [
            'users' => 'App\Models\User',
            'voter_registrations' => 'App\Models\VoterRegistration',
            // 'orders' => 'App\Models\Order',
            // Add more tables as needed
        ];

        foreach ($tables as $table => $model) {
            $columns = Schema::getColumnListing($table);

            $defaultSettings = [];

            foreach ($columns as $column) {
                // Skip system columns
                if (in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                    continue;
                }

                $defaultSettings[] = [
                    'model_name'    => $model,
                    'field_name'    => $column,
                    'required'   => 1,
                    'min_length'    => null,
                    'max_length'    => null,
                    'regex'         => null,
                    'unique_table'  => null,
                    'unique_column' => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }

            if (!empty($defaultSettings)) {
                DB::table('model_field_settings')->insert($defaultSettings);
            }
        }
    }
}
// class ModelFieldSettingsSeeder extends Seeder
// {
//     public function run()
//     {
//         $fields = [
//             [
//                 'model_name' => 'App\Models\User',
//                 'field_name' => 'user_id',
//                 'required' => 1,
//                 'min_length' => null,
//                 'max_length' => null,
//                 'regex' => null,
//                 'unique_table' => null,
//                 'unique_column' => null,
//             ],
//             [
//                 'model_name' => 'App\Models\User',
//                 'field_name' => 'name',
//                 'required' => 1,
//                 'min_length' => null,
//                 'max_length' => null,
//                 'regex' => null,
//                 'unique_table' => null,
//                 'unique_column' => null,
//             ],
//             [
//                 'model_name' => 'App\Models\User',
//                 'field_name' => 'password',
//                 'required' => 1,
//                 'min_length' => null,
//                 'max_length' => null,
//                 'regex' => null,
//                 'unique_table' => null,
//                 'unique_column' => null,
//             ],
//             [
//                 'model_name' => 'App\Models\User',
//                 'field_name' => 'password',
//                 'required' => 1,
//                 'min_length' => null,
//                 'max_length' => null,
//                 'regex' => null,
//                 'unique_table' => null,
//                 'unique_column' => null,
//             ]
//         ];


//         DB::table('model_field_settings')->insert($fields);
//     }
// }
