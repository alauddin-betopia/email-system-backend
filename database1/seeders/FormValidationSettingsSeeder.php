<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FormValidationSettingsSeeder extends Seeder
{
    public function run()
    {
        // List of tables and their corresponding models
        $tables = [
            'panels' => 'App\Models\Panel',
            'voter_registrations' => 'App\Models\VoterRegistration',
            // 'voter_registrations' => 'App\Models\VoterRegistration',
            // Add more tables and models as needed
        ];

        foreach ($tables as $table => $model) {

            // Get all columns for this table
            $columns = Schema::getColumnListing($table);

            // Skip system columns
            $columns = array_diff($columns, ['id', 'created_at', 'updated_at', 'deleted_at']);

            $insertData = [];

            foreach ($columns as $column) {
                // Default attributes for each field
                $defaultAttributes = [
                    'required' => true,
                    'min' => null,
                    'max' => null,
                    'regex' => null,
                    'unique_table' => null,
                    'unique_column' => null,
                    'data_type' => Schema::getColumnType($table, $column),
                ];

                $insertData[] = [
                    'model_name' => $model,
                    'field_name' => $column,
                    'attributes' => json_encode($defaultAttributes),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($insertData)) {
                DB::table('form_validation_settings')->insert($insertData);
            }
        }
    }
}
