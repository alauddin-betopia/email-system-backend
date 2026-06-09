<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\PaymentGateway;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles first
        $this->call(SettingSeeder::class);
        $this->call(PaymentGatewaySeeder::class);
        $this->call(PanelSeeder::class);
        $this->call(RoleSeeder::class);
        
        // 2. Then create Permissions and assign them to roles (like Super Admin)
        $this->call(PermissionSeeder::class);
        
        // 3. Create Users
        $this->call(UserSeeder::class);

        // 4. Assign roles to users
        $this->call(UserRoleSeeder::class);
        $this->call(PaymentMethodSeeder::class);

        // 5. Other seeders (panels, membership types, voter registrations, etc.)
        //    These can be called after users, roles, and permissions are set up

        $this->call(MembershipTypeSeeder::class);
        // $this->call(MemberRegistrationSeeder::class); 

        // $this->call(VoterRegistrationSeeder::class); 

        $this->call(CandidateTypeSeeder::class);
        $this->call(CandidateSeeder::class);

        $this->call(ElectionSetupSeeder::class);
        $this->call(BoothAndDeviceSeeder::class);

        // This seeder might also assign specific permissions to roles/users,
        // so it should generally run after permissions and roles are established.
        $this->call(ManuallySetPermissionSeeder::class);


        // Validation - Seed Model Field Setting
        $this->call(ModelFieldSettingsSeeder::class);
        $this->call(FormValidationSettingsSeeder::class);
        $this->call(OrganizationSeeder::class);
        $this->call(IntegrationSeeder::class);

    }
}
