<?php

namespace Database\Seeders;

use App\Models\Panel;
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

        // EC User
        $role = Role::where('name', 'Election Commission')->where('guard_name', 'api')->first();
        // Find the 'Admin User' created in UserSeeder
        $user = User::where('email', 'electioncommission@gmail.com')->first();

        $this->command->info('Assigning Election Commission role to ' . ($user ? $user->email : 'no user found'));
        if ($role && $user) {
            $user->assignRole($role);
            $this->command->info('Assigned Election Commission role to ' . $user->email);
        } else {
            $this->command->warn('Could not assign Election Commission role. Ensure RoleSeeder and UserSeeder run first, and the user/role exist.');
        }

        // Poll Officer User
        $role = Role::where('name', 'Poll Officer')->where('guard_name', 'api')->first();
        // Find the 'Admin User' created in UserSeeder
        $user = User::where('email', 'pollofficer@gmail.com')->first();

        $this->command->info('Assigning Poll Officer role to ' . ($user ? $user->email : 'no user found'));
        if ($role && $user) {
            $user->assignRole($role);
            $this->command->info('Assigned Poll Officer role to ' . $user->email);
        } else {
            $this->command->warn('Could not assign Poll Officer role. Ensure RoleSeeder and UserSeeder run first, and the user/role exist.');
        }

        // Poll Officer User
        $role = Role::where('name', 'Panel Admin')->where('guard_name', 'api')->first();
        // Find the 'Admin User' created in UserSeeder
        $user = User::where('email', 'panelA@gmail.com')->first();

        $this->command->info('Assigning Panel Admin role to ' . ($user ? $user->email : 'no user found'));
        if ($role && $user) {
            $user->assignRole($role);
            $this->command->info('Assigned Panel Admin role to ' . $user->email);
        } else {
            $this->command->warn('Could not assign Panel Admin role. Ensure RoleSeeder and UserSeeder run first, and the user/role exist.');
        }


        // Poll Officer User
        $role = Role::where('name', 'Panel Admin')->where('guard_name', 'api')->first();
        // Find the 'Admin User' created in UserSeeder
        $user = User::where('email', 'panelB@gmail.com')->first();

        $this->command->info('Assigning Panel Admin role to ' . ($user ? $user->email : 'no user found'));
        if ($role && $user) {
            $user->assignRole($role);
            $this->command->info('Assigned Panel Admin role to ' . $user->email);
        } else {
            $this->command->warn('Could not assign Panel Admin role. Ensure RoleSeeder and UserSeeder run first, and the user/role exist.');
        }


        $this->command->info('UserRoleSeeder completed.');
    }
    
    // public function run(): void
    // {
    //     // Fetch roles
    //     $role = Role::where('name', 'Super Admin')->first();
    //     $adminRole = Role::where('name', 'Admin')->first();

    //     // Assign roles based on the user ID
    //     $users = User::all(); // Fetch all users

    //     foreach ($users as $user) {
    //         if ($user->id == 1 && $role) {
    //             // Assign 'Super Admin' role to user with ID 1
    //             $user->assignRole($role);
    //         } elseif ($adminRole) {
    //             // Assign 'Admin' role to all other users
    //             $user->assignRole($adminRole);
    //         }
    //     }
    // }
    
}
