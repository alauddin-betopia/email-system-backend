<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ManuallySetPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $permissions_Election_Commission = [
            // Dashboard
            "dashboard-view",

            // User
            "user-view",
            "user-get-by-id",
            "user-create",
            "user-edit",
            "user-delete",

            // Notification
            "notification-view",
            "notification-get-by-id",
            "notification-create",
            "notification-edit",
            "notification-delete",

            // ActivityLog
            "activityLog-view",

            // Role
            "role-view",
            "role-get-by-id",
            "role-create",
            "role-edit",
            "role-delete",

            // Permission
            "permission-view",
            "permission-get-by-id",
            "permission-create",
            "permission-edit",
            "permission-delete",
            "permission-createCrudPermissions",

            // RoleHasPermission
            "roleHasPermission-view",
            "roleHasPermission-get_data_by_role_id",
            "roleHasPermission-sync",
            "roleHasPermission-give",

            // Panel
            "panel-view",
            "panel-get-by-id",
            "panel-create",
            "panel-edit",
            "panel-delete",

            // MembershipType
            "membershipType-view",
            "membershipType-get-by-id",
            "membershipType-create",
            "membershipType-edit",
            "membershipType-delete",

            // VoterRegistration
            "voterRegistration-view",
            "voterRegistration-get-by-id",
            "voterRegistration-create",
            "voterRegistration-delete",

            "voterRegistration-edit",
            "voterRegistration-edit-basic",
            "voterRegistration-edit-photo",
            "voterRegistration-edit-license",
            "voterRegistration-edit-membership",
            "voterRegistration-approve-multiple",
            "voterRegistration-dispute-multiple",
            "voterRegistration-make-payment",
            // "voterRegistration-edit-voted-at",

            "voterRegistration-export",
            "voterRegistration-import",
            "voterRegistration-filter",

        ];


        // Find the desired role
        $role_name = 'Election Commission';
        $role = Role::where('name', $role_name)->first();

        if ($role) {
            // Fetch only the permissions in the $permissions_Election_Commission array
            $permissionsToSync_Election_Commission = Permission::whereIn('name', $permissions_Election_Commission)->get();

            // Sync these permissions with the role
            $role->syncPermissions($permissionsToSync_Election_Commission);
        }
        


        // ------------
        // Panel Admin
        // ------------

        $permissions_PanelAdmin = [
            // Dashboard
            "dashboard-view",

            // User
            "user-view",
            "user-get-by-id",
            "user-create",
            "user-edit",
            "user-delete",

            // Notification
            "notification-view",
            "notification-get-by-id",
            // "notification-create",
            // "notification-edit",
            // "notification-delete",

            // ActivityLog
            // "activityLog-view",

            // Role
            "role-view",
            "role-get-by-id",
            // "role-create",
            // "role-edit",
            // "role-delete",

            // Permission
            "permission-view",
            "permission-get-by-id",
            // "permission-create",
            // "permission-edit",
            // "permission-delete",
            // "permission-createCrudPermissions",

            // RoleHasPermission
            "roleHasPermission-view",
            // "roleHasPermission-get_data_by_role_id",
            // "roleHasPermission-sync",
            // "roleHasPermission-give",

            // Panel
            "panel-view",
            "panel-get-by-id",
            // "panel-create",
            // "panel-edit",
            // "panel-delete",

            // MembershipType
            "membershipType-view",
            "membershipType-get-by-id",
            "membershipType-create",
            "membershipType-edit",
            "membershipType-delete",

            // VoterRegistration
            "voterRegistration-view",
            "voterRegistration-get-by-id",
            "voterRegistration-create",
            "voterRegistration-delete",

            "voterRegistration-edit",
            "voterRegistration-edit-basic",
            "voterRegistration-edit-photo",
            "voterRegistration-edit-license",
            "voterRegistration-edit-membership",
            "voterRegistration-approve-only",
            "voterRegistration-dispute-only",
            "voterRegistration-make-payment",
            // "voterRegistration-edit-voted-at",

            "voterRegistration-export",
            "voterRegistration-import",
            "voterRegistration-filter",
        ];


        // Find the desired role
        $role_name = 'Panel Admin';
        $role = Role::where('name', $role_name)->first();

        if ($role) {
            // Fetch only the permissions in the $permissions_PanelAdmin array
            $permissionsToSync_PanelAdmin = Permission::whereIn('name', $permissions_PanelAdmin)->get();

            // Sync these permissions with the role
            $role->syncPermissions($permissionsToSync_PanelAdmin);
        }


        // ------------
        //  Poll Officer
        // ------------

        // Poll Officer
        $permissions_PollOfficer = [
            // Dashboard
            "dashboard-view",

            // User
            "user-view",
            "user-get-by-id",
            "user-create",
            "user-edit",
            "user-delete",

            // Notification
            "notification-view",
            "notification-get-by-id",
            // "notification-create",
            // "notification-edit",
            // "notification-delete",

            // ActivityLog
            // "activityLog-view",

            // Role
            "role-view",
            "role-get-by-id",
            // "role-create",
            // "role-edit",
            // "role-delete",

            // Permission
            "permission-view",
            "permission-get-by-id",
            // "permission-create",
            // "permission-edit",
            // "permission-delete",
            // "permission-createCrudPermissions",

            // RoleHasPermission
            "roleHasPermission-view",
            // "roleHasPermission-get_data_by_role_id",
            // "roleHasPermission-sync",
            // "roleHasPermission-give",

            // Panel
            "panel-view",
            "panel-get-by-id",
            // "panel-create",
            // "panel-edit",
            // "panel-delete",

            // // MembershipType
            "membershipType-view",
            "membershipType-get-by-id",
            // "membershipType-create",
            // "membershipType-edit",
            // "membershipType-delete",

            // VoterRegistration
            "voterRegistration-view",
            "voterRegistration-get-by-id",
            "voterRegistration-create",
            "voterRegistration-delete",

            // "voterRegistration-edit",
            // "voterRegistration-edit-basic",
            // "voterRegistration-edit-photo",
            // "voterRegistration-edit-license",
            // "voterRegistration-edit-membership",
            // "voterRegistration-approve",
            // "voterRegistration-dispute",
            // "voterRegistration-make-payment",
            "voterRegistration-edit-voted-at",

            // "voterRegistration-export",
            // "voterRegistration-import",
            // "voterRegistration-filter",
        ];


        // Find the desired role
        $role_name = 'Poll Officer';
        $role = Role::where('name', $role_name)->first();

        if ($role) {
            // Fetch only the permissions in the $permissions_PollOfficer array
            $permissionsToSync_PollOfficer = Permission::whereIn('name', $permissions_PollOfficer)->get();

            // Sync these permissions with the role
            $role->syncPermissions($permissionsToSync_PollOfficer);
        }


    }
}
