<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Find the 'Super Admin' role
        $role = Role::where('name', 'Super Admin')->where('guard_name', 'api')->first();
        // Find the 'Admin User' created in UserSeeder
        $user = User::where('email', 'superAdmin@gmail.com')->first();

        $this->command->info('Assigning Super Admin role to ' . ($user ? $user->email : 'no user found'));
        if ($role && $user) {
            $user->assignRole($role);
            $this->command->info('Assigned Super Admin role to ' . $user->email);
        } else {
            $this->command->warn('Could not assign Super Admin role. Ensure RoleSeeder and UserSeeder run first, and the user/role exist.');
        }

    }
    
}
