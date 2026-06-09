<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $guard = 'api';

        $permissions = [
            // Dashboard Management
            [
                "module" => "dashboard",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "dashboard-view", "page_url" => "dashboard", "backend_url" => "dashboard/get"],
                ]
            ],

            // User Management
            [
                "module" => "user",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "user-view", "page_url" => "user", "backend_url" => "users/get"],
                    ["name" => "user-get-by-id", "page_url" => "get_user/:id", "backend_url" => "users/get/{id}"],
                    ["name" => "user-create", "page_url" => "add_user", "backend_url" => "users/store"],
                    ["name" => "user-edit", "page_url" => "edit_user/:id", "backend_url" => "users/update/{id}"],
                    ["name" => "user-delete", "page_url" => "delete_user/:id", "backend_url" => "users/destroy/{id}"],
                ]
            ],

            // Role Management
            [
                "module" => "role",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "role-view", "page_url" => "role", "backend_url" => "roles/get"],
                    ["name" => "role-get-by-id", "page_url" => "get_role/:id", "backend_url" => "roles/get/{id}"],
                    ["name" => "role-create", "page_url" => "add_role", "backend_url" => "roles/store"],
                    ["name" => "role-edit", "page_url" => "edit_role/:id", "backend_url" => "roles/update/{id}"],
                    ["name" => "role-delete", "page_url" => "delete_role/:id", "backend_url" => "roles/destroy/{id}"],
                ]
            ],

            // Permission & Role-Permission Sync
            [
                "module" => "permission",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "permission-view", "page_url" => "permission", "backend_url" => "permissions/get"],
                    ["name" => "roleHasPermission-view", "page_url" => "roleHasPermission", "backend_url" => "roleHasPermissions/get"],
                    ["name" => "roleHasPermission-sync", "page_url" => "sync_permission", "backend_url" => "roleHasPermissions/syncRolePermissions/{role_id}"],
                ]
            ],

            // Voter Registration Management
            [
                "module" => "voterRegistration",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "voterRegistration-view", "page_url" => "voterRegistration", "backend_url" => "voter-registrations/get"],
                    ["name" => "voterRegistration-get-by-id", "page_url" => "get_voterRegistration/:id", "backend_url" => "voter-registrations/get/{id}"],
                    ["name" => "voterRegistration-create", "page_url" => "add_voterRegistration", "backend_url" => "voter-registrations/createFromAdminPanel"],
                    ["name" => "voterRegistration-edit", "page_url" => "edit_voterRegistration/:id", "backend_url" => "voter-registrations/update/{id}"],
                    ["name" => "voterRegistration-delete", "page_url" => "delete_voterRegistration/:id", "backend_url" => "voter-registrations/destroy/{id}"],
                    ["name" => "voterRegistration-import", "page_url" => "import_voter", "backend_url" => "voter-registrations/import"],
                    ["name" => "voterRegistration-payment-view", "page_url" => "voter_payments", "backend_url" => "voter-registrations/get-payment-transactions"],
                ]
            ],

            // Member Registration Management
            [
                "module" => "memberRegistration",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "memberRegistration-view", "page_url" => "memberRegistration", "backend_url" => "member-registrations/get"],
                    ["name" => "memberRegistration-get-by-id", "page_url" => "get_memberRegistration/:id", "backend_url" => "member-registrations/get/{id}"],
                    ["name" => "memberRegistration-create", "page_url" => "add_memberRegistration", "backend_url" => "member-registrations/createFromAdminPanel"],
                    ["name" => "memberRegistration-edit", "page_url" => "edit_memberRegistration/:id", "backend_url" => "member-registrations/update/{id}"],
                    ["name" => "memberRegistration-delete", "page_url" => "delete_memberRegistration/:id", "backend_url" => "member-registrations/destroy/{id}"],
                    ["name" => "memberRegistration-import", "page_url" => "import_member", "backend_url" => "member-registrations/import"],
                    ["name" => "memberRegistration-payment-view", "page_url" => "member_payments", "backend_url" => "member-registrations/get-payment-transactions"],
                ]
            ],

            // Candidate Management
            [
                "module" => "candidate",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "candidate-view", "page_url" => "candidates", "backend_url" => "candidate/get"],
                    ["name" => "candidate-create", "page_url" => "add_candidate", "backend_url" => "candidate/store"],
                    ["name" => "candidate-edit", "page_url" => "edit_candidate/:id", "backend_url" => "candidate/update/{id}"],
                    ["name" => "candidate-type-manage", "page_url" => "candidate_types", "backend_url" => "candidate-type/store"],
                ]
            ],

            // Device & Booth Management
            [
                "module" => "device",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "device-view", "page_url" => "devices", "backend_url" => "device/get"],
                    ["name" => "device-manage", "page_url" => "manage_device", "backend_url" => "device/store"],
                    ["name" => "booth-view", "page_url" => "booths", "backend_url" => "booth/get"],
                    ["name" => "booth-manage", "page_url" => "manage_booth", "backend_url" => "booth/store"],
                    ["name" => "booth-device-manage", "page_url" => "booth_devices", "backend_url" => "booth-device/store"],
                ]
            ],

            // Election Setup
            [
                "module" => "electionSetup",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "election-setup-view", "page_url" => "election_setup", "backend_url" => "election-setup/get"],
                    ["name" => "election-setup-manage", "page_url" => "manage_election", "backend_url" => "election-setup/store"],
                ]
            ],

            // Manual Votes & Batch Import
            [
                "module" => "manualVote",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "manual-vote-view", "page_url" => "manual_votes", "backend_url" => "manual-votes/get"],
                    ["name" => "manual-vote-manage", "page_url" => "manage_manual_vote", "backend_url" => "manual-votes/store"],
                    ["name" => "batch-import-view", "page_url" => "batch_imports", "backend_url" => "batch-import/get"],
                    ["name" => "batch-import-manage", "page_url" => "manage_batch_import", "backend_url" => "batch-import/store"],
                ]
            ],

            // Secret Keys & Logs
            [
                "module" => "secretKey",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "secret-key-send", "page_url" => "send_keys", "backend_url" => "send-secret-keys"],
                    ["name" => "activity-log-view", "page_url" => "activity_logs", "backend_url" => "activity-logs/get"],
                    ["name" => "device-log-view", "page_url" => "device_logs", "backend_url" => "device-activity-logs"],
                ]
            ],

            // Panel Management
            [
                "module" => "panel",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "panel-view", "page_url" => "panel", "backend_url" => "panels/get"],
                    ["name" => "panel-get-by-id", "page_url" => "get_panel/:id", "backend_url" => "panels/get/{id}"],
                    ["name" => "panel-create", "page_url" => "add_panel", "backend_url" => "panels/store"],
                    ["name" => "panel-edit", "page_url" => "edit_panel/:id", "backend_url" => "panels/update/{id}"],
                    ["name" => "panel-delete", "page_url" => "delete_panel/:id", "backend_url" => "panels/destroy/{id}"],
                ]
            ],

            // Metadata Management
            [
                "module" => "contact",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "contact-view", "page_url" => "contact", "backend_url" => "contact/get"],
                    ["name" => "contact-get-by-id", "page_url" => "get_contact/:id", "backend_url" => "contact/get/{id}"],
                    ["name" => "contact-create", "page_url" => "add_contact", "backend_url" => "contact/store"],
                    ["name" => "contact-edit", "page_url" => "edit_contact/:id", "backend_url" => "contact/update/{id}"],
                    ["name" => "contact-delete", "page_url" => "delete_contact/:id", "backend_url" => "contact/destroy/{id}"],
                ]
            ],

            // Payment Gateway Management
            [
                "module" => "paymentGateway",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "payment-gateway-view", "page_url" => "payment-gateway", "backend_url" => "payment-gateway/get"],
                    ["name" => "payment-gateway-get-by-id", "page_url" => "get_payment_gateway/:id", "backend_url" => "payment-gateway/get/{id}"],
                    ["name" => "payment-gateway-create", "page_url" => "add_payment_gateway", "backend_url" => "payment-gateway/store"],
                    ["name" => "payment-gateway-edit", "page_url" => "edit_payment_gateway/:id", "backend_url" => "payment-gateway/update/{id}"],
                    ["name" => "payment-gateway-delete", "page_url" => "delete_payment_gateway/:id", "backend_url" => "payment-gateway/destroy/{id}"],
                ]
            ],

            // // MembershipType Management
            [
                "module" => "membershipType",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "membershipType-view", "page_url" => "membershipType", "backend_url" => "membership-type/get"],
                    ["name" => "membershipType-get-by-id", "page_url" => "get_membershipType/:id", "backend_url" => "membership-type/get/{id}"],
                    ["name" => "membershipType-create", "page_url" => "add_membershipType", "backend_url" => "membership-type/store"],
                    ["name" => "membershipType-edit", "page_url" => "edit_membershipType/:id", "backend_url" => "membership-type/update/{id}"],
                    ["name" => "membershipType-delete", "page_url" => "delete_membershipType/:id", "backend_url" => "membership-type/destroy/{id}"],
                ]
            ],

            // Integration Management
            [
                "module" => "integration",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "integration-view", "page_url" => "integration", "backend_url" => "integration/get"],
                    ["name" => "integration-get-by-id", "page_url" => "get_integration/:id", "backend_url" => "integration/get/{id}"],
                    ["name" => "integration-create", "page_url" => "add_integration", "backend_url" => "integration/store"],
                    ["name" => "integration-edit", "page_url" => "edit_integration/:id", "backend_url" => "integration/update/{id}"],
                    ["name" => "integration-delete", "page_url" => "delete_integration/:id", "backend_url" => "integration/destroy/{id}"],
                ]
            ],

            // Organization Management
            [
                "module" => "organization",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "organization-view", "page_url" => "organization", "backend_url" => "organization/get"],
                    ["name" => "organization-get-by-id", "page_url" => "get_organization/:id", "backend_url" => "organization/get/{id}"],
                    ["name" => "organization-create", "page_url" => "add_organization", "backend_url" => "organization/store"],
                    ["name" => "organization-edit", "page_url" => "edit_organization/:id", "backend_url" => "organization/update/{id}"],
                    ["name" => "organization-delete", "page_url" => "delete_organization/:id", "backend_url" => "organization/destroy/{id}"],
                ]
            ],

            // Settings
            [
                "module" => "setting",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "setting-view", "page_url" => "settings", "backend_url" => "settings/get"],
                    ["name" => "setting-edit", "page_url" => "settings", "backend_url" => "settings/update/{key}"],
                ]
            ],

            // Form Validation Settings
            [
                "module" => "formValidationSetting",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "form-validation-setting-view", "page_url" => "form-validation-settings", "backend_url" => "form-validation-settings/get"],
                    ["name" => "form-validation-setting-edit", "page_url" => "form-validation-settings", "backend_url" => "form-validation-settings/update"],
                ]
            ],
        ];

        foreach ($permissions as $moduleData) {
            foreach ($moduleData['permissions'] as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission['name'], 'guard_name' => $moduleData['guard']],
                    [
                        'page_url' => $permission['page_url'],
                        'backend_url' => $permission['backend_url'],
                        'module' => $moduleData['module']
                    ]
                );
            }
        }

        $role = Role::where('name', 'Super Admin')->first();
        if ($role) {
            $role->syncPermissions(Permission::all());
        }
    }
}