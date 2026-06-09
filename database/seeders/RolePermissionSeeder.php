<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
   public function run()
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Define roles
        $roles = [
            'Super Admin',
            'Admin',
            'Editor',
            'User',
            'Modarator',
        ];

        // Create or update roles
        foreach ($roles as $roleName) {
            Role::updateOrCreate(['name' => $roleName], ['guard_name' => 'web']);
        }

        // Define permissions
        $permissions = [
            // 'Dashboard' => [
            //     'Dashboard Cards',
            //     'Dashboard Charts',
            //     'Dashboard Pie Charts',
            // ],
            'User' => [
                'User List',
                'Create User',
                'Edit User',
               // 'Show User',
                'Delete User',
            ],
            'Contact' => [
                'Contacts List',
                'Create Contacts',
                'Edit Contacts',
               // 'Show Contacts',
                'Delete Contacts',
            ],
            'Contact Groups'=>[
                'Contact Groups List',
                'Create Contact Groups',
                'Edit Contact Groups',
                'Show Contact Groups',
                'Delete Contact Groups'
            ],

            'Role' => [
                'Role List',
                'Create Role',
                'Edit Role',
                'Delete Role',
            ],
            'Company' => [
                'Company List',
                'Create Company',
                'Edit Company',
               // 'Show Company',
                'Delete Company',
            ],
            'Branch' => [
                'Branch List',
                'Create Branch',
                'Edit Branch',
               // 'Show Branch',
                'Delete Branch',
            ],
            'Designation' => [
                'Designation List',
                'Create Designation',
                'Edit Designation',
               // 'Show Designation',
                'Delete Designation',
            ],
            'Department' => [
                'Department List',
                'Create Department',
                'Edit Department',
                //'Show Department',
                'Delete Department',
            ],
            'Campaign' => [
                'Campaign List',
                'Create Campaign',
                'Edit Campaign',
                'Show Campaign',
                'Delete Campaign',
                'Show Recipients',
                'Delivery Activity'
            ],
            'Email Template' => [
                'Email Template List',
                'Create Email Template',
                'Edit Email Template',
                'Show Email Template',
                'Delete Email Template',
            ],
            'Compose Mail' => [
                'Mail List',
                'Create Mail',

                // 'Show Mail',
                'Delete Mail',
                'Show Recipients',
                'Delivery Activity'
            ],
            'Reports' => [
                'Individual Mail Report',
                'Campaign Mail Report',
            ],
            'System Settings' => [
                'View Settings',
                'Edit Settings',
            ],
        ];

        // Create or update parent and child permissions
        foreach ($permissions as $parent => $childs) {
            $parentPermission = Permission::updateOrCreate(
                ['name' => $parent, 'parent_id' => null],
                ['guard_name' => 'web']
            );

            foreach ($childs as $child) {
                Permission::updateOrCreate(
                    ['name' => $child],
                    [
                        'guard_name' => 'web',
                        // 'parent_id' => $parentPermission->id
                    ]
                );
            }
        }
    }
}


