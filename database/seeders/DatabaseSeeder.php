<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\EmailTemplate;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\SettingsSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(RoleSeeder::class);
        
        // 2. Then create Permissions and assign them to roles (like Super Admin)
        $this->call(PermissionSeeder::class);
        $this->call([
            // RolePermissionSeeder::class,
            
            UserSeeder::class,
            UserRoleSeeder::class,

            CompaniesSeeder::class,
            BranchesSeeder::class,
            DepartmentsSeeder::class,
            ContactsSeeder::class,
            DesignationsSeeder::class,
            EmailTemplateSeeder::class,
            CampaignSeeder::class,
            SettingSmtpSeeder::class,
            SettingApplicationSeeder::class,
        ]);
    }
}
