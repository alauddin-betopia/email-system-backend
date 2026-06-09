<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'SuperAdmin',
            'email' => 'superAdmin@gmail.com',
            'phone' => '0123456789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            'gender' => 'Male',
            'status' => 1,
            'email_verified_at' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'comA',
            'email' => 'coma@gmail.com',
            'phone' => '0123456789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            // 'gender' => 'Male',
            'status' => 1,
            'email_verified_at' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'company_id' => 1,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        DB::table('users')->insert([
            'uuid' => (string) Str::uuid(),
            'name' => 'comb',
            'email' => 'comb@gmail.com',
            'phone' => '0123456789',
            'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
            // 'gender' => 'Male',
            'status' => 1,
            'email_verified_at' => null,
            'token' => null,
            'ttl' => null,
            'remember_token' => null,
            'company_id' => 2,
            'created_at' => '2024-10-07 10:59:24',
            'updated_at' => '2024-10-07 10:59:24',
        ]);

        // DB::table('users')->insert([
        //     'uuid' => (string) Str::uuid(),
        //     'name' => 'Panel B',
        //     'email' => 'panelB@gmail.com',
        //     'phone' => '01234567819',
        //     'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
        //     'gender' => 'Male',
        //     'profile_image_link' => null,
        //     'status' => 1,
        //     'email_verified_at' => null,
        //     'panel_id' => 2,
        //     'token' => null,
        //     'ttl' => null,
        //     'remember_token' => null,
        //     'created_at' => '2024-10-07 10:59:24',
        //     'updated_at' => '2024-10-07 10:59:24',
        // ]);

    //     DB::table('users')->insert([
    //         'uuid' => (string) Str::uuid(),
    //         'name' => 'ElectionCommissionUser',
    //         'email' => 'electioncommission@gmail.com',
    //         'phone' => '01234516789',
    //         'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
    //         'gender' => 'Male',
    //         'profile_image_link' => null,
    //         'status' => 1,
    //         'email_verified_at' => null,
    //         'panel_id' => null,
    //         'token' => null,
    //         'ttl' => null,
    //         'remember_token' => null,
    //         'created_at' => '2024-10-07 10:59:24',
    //         'updated_at' => '2024-10-07 10:59:24',
    //     ]);


    //     DB::table('users')->insert([
    //         'uuid' => (string) Str::uuid(),
    //         'name' => 'PollOfficerUser',
    //         'email' => 'pollofficer@gmail.com',
    //         'phone' => '01123456789',
    //         'password' => '$2y$12$hq54ymc7ynsFUPOqqkAoKuiTJJixxOXKwZpc3e3hVJ0DcOglAZ5Hu', // encrypted password
    //         'gender' => 'Male',
    //         'profile_image_link' => null,
    //         'status' => 1,
    //         'email_verified_at' => null,
    //         'panel_id' => null,
    //         'token' => null,
    //         'ttl' => null,
    //         'remember_token' => null,
    //         'created_at' => '2024-10-07 10:59:24',
    //         'updated_at' => '2024-10-07 10:59:24',
    //     ]);

    }
}

// namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

// class UserSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         // Ensure roles exist
//         $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
//         $userRole = Role::firstOrCreate(['name' => 'User']);

//         // Sync permissions for Super-Admin
//         $permissions = Permission::pluck('id')->all();
//         if (!empty($permissions)) {
//             $superAdminRole->syncPermissions($permissions);
//         }

//         $users = [
//             [
//                 'email' => 'admin@example.com',
//                 'name'  => 'Admin User',
//                 'type'  => 'admin',
//                 'password' => bcrypt('password'),
//                 'role' => $superAdminRole,
//             ],
//             [
//                 'email' => 'user@example.com',
//                 'name'  => 'General User',
//                 'type'  => 'user',
//                 'password' => bcrypt('password'),
//                 'role' => $userRole,
//             ],
//         ];

//         foreach ($users as $data) {
//             $role = $data['role'];
//             unset($data['role']); // Remove role from user data

//             $user = User::updateOrCreate(
//                 ['email' => $data['email']],
//                 $data
//             );

//             $user->assignRole(1);
//             // $user->assignRole([$role->id]);
//         }
//     }
// }
