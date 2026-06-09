<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Str;

class CandidateTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('candidate_types')->insert([
            [
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => 'a1639dc1-ab5a-4d09-9814-3ac11a071045',
                'name' => 'President',
                'description' => 'President description',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 09:54:00',
                'updated_at' => '2025-10-29 11:37:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => '6232ded0-3361-4c55-afc9-cf1adc514aa0',
                'name' => 'Vice President',
                'description' => 'Vice President',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 11:12:00',
                'updated_at' => '2025-10-29 11:13:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => 'e701b5a4-fcf5-46ef-9d7e-06261ccaa6ed',
                'name' => 'General Secretary',
                'description' => 'General Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 11:41:00',
                'updated_at' => '2025-10-29 11:41:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => '3812181a-e15b-4493-80c8-f184bfeaa836',
                'name' => 'Joint Secretary',
                'description' => 'Joint Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 12:44:00',
                'updated_at' => '2025-10-29 12:44:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => '9ae93f5c-ad43-4b00-be33-b0e7df14be5e',
                'name' => 'Finance Secretary',
                'description' => 'Finance Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 14:54:00',
                'updated_at' => '2025-10-29 14:54:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => '8a216097-7df9-4107-8be9-20bed8986b9e',
                'name' => 'Organizing Secretary',
                'description' => 'Organizing Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-29 16:14:00',
                'updated_at' => '2025-10-29 16:15:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => '74a80793-7800-4bfb-89ba-5435b470847f',
                'name' => 'Cutural Secretary',
                'description' => 'Cutural Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-10-30 04:32:00',
                'updated_at' => '2025-10-30 04:32:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => 'ccbffeef-a2e8-4ed3-8269-53571c13c75d',
                'name' => 'Public Relation Secretary',
                'description' => 'Public Relation Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-11-01 03:17:00',
                'updated_at' => '2025-11-01 03:17:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => 'a51a50a4-54c3-4068-9959-8f4d6acf89e1',
                'name' => 'Sports Secretary',
                'description' => 'Sports Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-11-01 03:19:00',
                'updated_at' => '2025-11-01 03:19:00',
            ],
            [                
                'code' =>  'CANDI-' . strtoupper(Str::random(8)),
                'uuid' => 'a7c8602f-57a3-417b-8dab-f69bff30ce2e',
                'name' => 'Executive Secretary',
                'description' => 'Executive Secretary',
                'created_by' => 1,
                'deleted_at' => null,
                'created_at' => '2025-11-01 03:20:00',
                'updated_at' => '2025-11-01 03:33:00',
            ],
        ]);
    }
}
