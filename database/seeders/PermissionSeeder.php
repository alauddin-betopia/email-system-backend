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

            // // Voter Registration Management
            // [
            //     "module" => "voterRegistration",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "voterRegistration-view", "page_url" => "voterRegistration", "backend_url" => "voter-registrations/get"],
            //         ["name" => "voterRegistration-get-by-id", "page_url" => "get_voterRegistration/:id", "backend_url" => "voter-registrations/get/{id}"],
            //         ["name" => "voterRegistration-create", "page_url" => "add_voterRegistration", "backend_url" => "voter-registrations/createFromAdminPanel"],
            //         ["name" => "voterRegistration-edit", "page_url" => "edit_voterRegistration/:id", "backend_url" => "voter-registrations/update/{id}"],
            //         ["name" => "voterRegistration-delete", "page_url" => "delete_voterRegistration/:id", "backend_url" => "voter-registrations/destroy/{id}"],
            //         ["name" => "voterRegistration-import", "page_url" => "import_voter", "backend_url" => "voter-registrations/import"],
            //         ["name" => "voterRegistration-payment-view", "page_url" => "voter_payments", "backend_url" => "voter-registrations/get-payment-transactions"],
            //     ]
            // ],

            // // Member Registration Management
            // [
            //     "module" => "memberRegistration",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "memberRegistration-view", "page_url" => "memberRegistration", "backend_url" => "member-registrations/get"],
            //         ["name" => "memberRegistration-get-by-id", "page_url" => "get_memberRegistration/:id", "backend_url" => "member-registrations/get/{id}"],
            //         ["name" => "memberRegistration-create", "page_url" => "add_memberRegistration", "backend_url" => "member-registrations/createFromAdminPanel"],
            //         ["name" => "memberRegistration-edit", "page_url" => "edit_memberRegistration/:id", "backend_url" => "member-registrations/update/{id}"],
            //         ["name" => "memberRegistration-delete", "page_url" => "delete_memberRegistration/:id", "backend_url" => "member-registrations/destroy/{id}"],
            //         ["name" => "memberRegistration-import", "page_url" => "import_member", "backend_url" => "member-registrations/import"],
            //         ["name" => "memberRegistration-payment-view", "page_url" => "member_payments", "backend_url" => "member-registrations/get-payment-transactions"],
            //     ]
            // ],

            // // Candidate Management
            // [
            //     "module" => "candidate",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "candidate-view", "page_url" => "candidates", "backend_url" => "candidate/get"],
            //         ["name" => "candidate-create", "page_url" => "add_candidate", "backend_url" => "candidate/store"],
            //         ["name" => "candidate-edit", "page_url" => "edit_candidate/:id", "backend_url" => "candidate/update/{id}"],
            //         ["name" => "candidate-type-manage", "page_url" => "candidate_types", "backend_url" => "candidate-type/store"],
            //     ]
            // ],

            // // Device & Booth Management
            // [
            //     "module" => "device",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "device-view", "page_url" => "devices", "backend_url" => "device/get"],
            //         ["name" => "device-manage", "page_url" => "manage_device", "backend_url" => "device/store"],
            //         ["name" => "booth-view", "page_url" => "booths", "backend_url" => "booth/get"],
            //         ["name" => "booth-manage", "page_url" => "manage_booth", "backend_url" => "booth/store"],
            //         ["name" => "booth-device-manage", "page_url" => "booth_devices", "backend_url" => "booth-device/store"],
            //     ]
            // ],

            // Contact Management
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

            // Company Management
            [
                "module" => "company",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "company-view", "page_url" => "company", "backend_url" => "company/get"],
                    ["name" => "company-get-by-id", "page_url" => "get_company/:id", "backend_url" => "company/get/{id}"],
                    ["name" => "company-create", "page_url" => "add_company", "backend_url" => "company/store"],
                    ["name" => "company-edit", "page_url" => "edit_company/:id", "backend_url" => "company/update/{id}"],
                    ["name" => "company-delete", "page_url" => "delete_company/:id", "backend_url" => "company/destroy/{id}"],
                ]
            ],

            // Branch Management
            [
                "module" => "branch",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "branch-view", "page_url" => "branch", "backend_url" => "branch/get"],
                    ["name" => "branch-get-by-id", "page_url" => "get_branch/:id", "backend_url" => "branch/get/{id}"],
                    ["name" => "branch-create", "page_url" => "add_branch", "backend_url" => "branch/store"],
                    ["name" => "branch-edit", "page_url" => "edit_branch/:id", "backend_url" => "branch/update/{id}"],
                    ["name" => "branch-delete", "page_url" => "delete_branch/:id", "backend_url" => "branch/destroy/{id}"],
                ]
            ],

            // Department Management
            [
                "module" => "department",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "department-view", "page_url" => "department", "backend_url" => "department/get"],
                    ["name" => "department-get-by-id", "page_url" => "get_department/:id", "backend_url" => "department/get/{id}"],
                    ["name" => "department-create", "page_url" => "add_department", "backend_url" => "department/store"],
                    ["name" => "department-edit", "page_url" => "edit_department/:id", "backend_url" => "department/update/{id}"],
                    ["name" => "department-delete", "page_url" => "delete_department/:id", "backend_url" => "department/destroy/{id}"],
                ]
            ],

            // Designation Management
            [
                "module" => "designation",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "designation-view", "page_url" => "designation", "backend_url" => "designation/get"],
                    ["name" => "designation-get-by-id", "page_url" => "get_designation/:id", "backend_url" => "designation/get/{id}"],
                    ["name" => "designation-create", "page_url" => "add_designation", "backend_url" => "designation/store"],
                    ["name" => "designation-edit", "page_url" => "edit_designation/:id", "backend_url" => "designation/update/{id}"],
                    ["name" => "designation-delete", "page_url" => "delete_designation/:id", "backend_url" => "designation/destroy/{id}"],
                ]
            ],

            // Campaign Management
            [
                "module" => "campaign",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "campaign-view", "page_url" => "campaign", "backend_url" => "campaign/get"],
                    ["name" => "campaign-get-by-id", "page_url" => "get_campaign/:id", "backend_url" => "campaign/get/{id}"],
                    ["name" => "campaign-create", "page_url" => "add_campaign", "backend_url" => "campaign/store"],
                    ["name" => "campaign-edit", "page_url" => "edit_campaign/:id", "backend_url" => "campaign/update/{id}"],
                    ["name" => "campaign-delete", "page_url" => "delete_campaign/:id", "backend_url" => "campaign/destroy/{id}"],
                ]
            ],

            // Email-Template Management
            [
                "module" => "email-template",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "email-template-view", "page_url" => "email-template", "backend_url" => "email-template/get"],
                    ["name" => "email-template-get-by-id", "page_url" => "get_email-template/:id", "backend_url" => "email-template/get/{id}"],
                    ["name" => "email-template-create", "page_url" => "add_email-template", "backend_url" => "email-template/store"],
                    ["name" => "email-template-edit", "page_url" => "edit_email-template/:id", "backend_url" => "email-template/update/{id}"],
                    ["name" => "email-template-delete", "page_url" => "delete_email-template/:id", "backend_url" => "email-template/destroy/{id}"],
                ]
            ],

            // Contact-Group Management
            [
                "module" => "contact-group",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "contact-group-view", "page_url" => "contact-group", "backend_url" => "contact-group/get"],
                    ["name" => "contact-group-get-by-id", "page_url" => "get_contact-group/:id", "backend_url" => "contact-group/get/{id}"],
                    ["name" => "contact-group-create", "page_url" => "add_contact-group", "backend_url" => "contact-group/store"],
                    ["name" => "contact-group-edit", "page_url" => "edit_contact-group/:id", "backend_url" => "contact-group/update/{id}"],
                    ["name" => "contact-group-delete", "page_url" => "delete_contact-group/:id", "backend_url" => "contact-group/destroy/{id}"],
                ]
            ],

            // Email Management
            [
                "module" => "email",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "email-view", "page_url" => "email", "backend_url" => "email/get"],
                    ["name" => "email-get-by-id", "page_url" => "get_email/:id", "backend_url" => "email/get/{id}"],
                    ["name" => "email-create", "page_url" => "add_email", "backend_url" => "email/store"],
                    ["name" => "email-edit", "page_url" => "edit_email/:id", "backend_url" => "email/update/{id}"],
                    ["name" => "email-delete", "page_url" => "delete_email/:id", "backend_url" => "email/destroy/{id}"],
                ]
            ],
 // batch import
        // Route::get('batch-import/get', [BatchImportController::class, 'index'])->name('batch-import.index')->middleware('permission:batch-import-view');
        // Route::get('batch-import/get/{id}', [BatchImportController::class, 'show'])->name('batch-import.show')->middleware('permission:batch-import-view');
        // Route::get('batch-import/detail/{id}', [BatchImportController::class, 'detail'])->name('batch-import.detail')->middleware('permission:batch-import-view');
        // Route::post('batch-import/store', [BatchImportController::class, 'store'])->name('batch-import.store')->middleware('permission:batch-import-create');
        // Route::post('batch-import/upload', [BatchImportController::class, 'upload'])->name('batch-import.upload')->middleware('permission:batch-import-create');
        // Route::put('batch-import/update/{id}', [BatchImportController::class, 'update'])->name('batch-import.update')->middleware('permission:batch-import-edit');
        // Route::delete('batch-import/{id}', [BatchImportController::class, 'destroy'])->name('batch-import.destroy')->middleware('permission:batch-import-delete');
        // Route::post('batch-import/migrate', [BatchImportController::class, 'migrateBatch'])->name('batch-import.migrateBatch')->middleware('permission:batch-import-migrate');


        // // batch import Detail
        // Route::get('batch-import-detail/get', [BatchImportDetailController::class, 'index'])->name('batch-import-detail.index')->middleware('permission:batch-import-view');
        // Route::get('batch-import-detail/get/{id}', [BatchImportDetailController::class, 'show'])->name('batch-import-detail.show')->middleware('permission:batch-import-view');
        // Route::get('batch-import-detail/detail/{id}', [BatchImportDetailController::class, 'detail'])->name('batch-import-detail.detail')->middleware('permission:batch-import-view');
        // Route::post('batch-import-detail/store', [BatchImportDetailController::class, 'store'])->name('batch-import-detail.store')->middleware('permission:batch-import-create');
        // Route::post('batch-import-detail/upload', [BatchImportDetailController::class, 'upload'])->name('batch-import-detail.upload')->middleware('permission:batch-import-create');
        // Route::patch('batch-import-detail/update/{id}', [BatchImportDetailController::class, 'update'])->name('batch-import-detail.update')->middleware('permission:batch-import-edit');
        // Route::delete('batch-import-detail/{id}', [BatchImportDetailController::class, 'destroy'])->name('batch-import-detail.destroy')->middleware('permission:batch-import-delete');


            // Batch Import

            [
                "module" => "batch-import",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "batch-import-view", "page_url" => "batch_imports", "backend_url" => "batch-import/get"],
                    ["name" => "batch-import-get-by-id", "page_url" => "get_batch_import/:id", "backend_url" => "batch-import/get/{id}"],
                    ["name" => "batch-import-create", "page_url" => "add_batch_import", "backend_url" => "batch-import/store"],
                    ["name" => "batch-import-edit", "page_url" => "edit_batch_import/:id", "backend_url" => "batch-import/update/{id}"],
                    ["name" => "batch-import-delete", "page_url" => "delete_batch_import/:id", "backend_url" => "batch-import/destroy/{id}"],
                    ["name" => "batch-import-migrate", "page_url" => "", "backend_url" => "batch-import/migrate"],
                ]
            ],
            
            // Batch Import Detail

            [
                "module" => "batch-import-detail",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "batch-import-detail-view", "page_url" => "batch_import_details", "backend_url" => "batch-import-detail/get"],
                    ["name" => "batch-import-detail-get-by-id", "page_url" => "get_batch_import_detail/:id", "backend_url" => "batch-import-detail/get/{id}"],
                    ["name" => "batch-import-detail-create", "page_url" => "add_batch_import_detail", "backend_url" => "batch-import-detail/store"],
                    ["name" => "batch-import-detail-edit", "page_url" => "edit_batch_import_detail/:id", "backend_url" => "batch-import-detail/update/{id}"],
                    ["name" => "batch-import-detail-delete", "page_url" => "delete_batch_import_detail/:id", "backend_url" => "batch-import-detail/destroy/{id}"],
                ]
            ],

            // // Election Setup
            // [
            //     "module" => "electionSetup",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "election-setup-view", "page_url" => "election_setup", "backend_url" => "election-setup/get"],
            //         ["name" => "election-setup-manage", "page_url" => "manage_election", "backend_url" => "election-setup/store"],
            //     ]
            // ],

            // // Manual Votes & Batch Import
            // [
            //     "module" => "manualVote",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "manual-vote-view", "page_url" => "manual_votes", "backend_url" => "manual-votes/get"],
            //         ["name" => "manual-vote-manage", "page_url" => "manage_manual_vote", "backend_url" => "manual-votes/store"],
            //         ["name" => "batch-import-view", "page_url" => "batch_imports", "backend_url" => "batch-import/get"],
            //         ["name" => "batch-import-manage", "page_url" => "manage_batch_import", "backend_url" => "batch-import/store"],
            //     ]
            // ],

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

            // // Panel Management
            // [
            //     "module" => "panel",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "panel-view", "page_url" => "panel", "backend_url" => "panels/get"],
            //         ["name" => "panel-get-by-id", "page_url" => "get_panel/:id", "backend_url" => "panels/get/{id}"],
            //         ["name" => "panel-create", "page_url" => "add_panel", "backend_url" => "panels/store"],
            //         ["name" => "panel-edit", "page_url" => "edit_panel/:id", "backend_url" => "panels/update/{id}"],
            //         ["name" => "panel-delete", "page_url" => "delete_panel/:id", "backend_url" => "panels/destroy/{id}"],
            //     ]
            // ],

            // // Metadata Management
            // [
            //     "module" => "metadata",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "metadata-view", "page_url" => "metadata", "backend_url" => "metadata/get"],
            //         ["name" => "metadata-get-by-id", "page_url" => "get_metadata/:id", "backend_url" => "metadata/get/{id}"],
            //         ["name" => "metadata-create", "page_url" => "add_metadata", "backend_url" => "metadata/store"],
            //         ["name" => "metadata-edit", "page_url" => "edit_metadata/:id", "backend_url" => "metadata/update/{id}"],
            //         ["name" => "metadata-delete", "page_url" => "delete_metadata/:id", "backend_url" => "metadata/destroy/{id}"],
            //     ]
            // ],

            // // Payment Gateway Management
            // [
            //     "module" => "paymentGateway",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "payment-gateway-view", "page_url" => "payment-gateway", "backend_url" => "payment-gateway/get"],
            //         ["name" => "payment-gateway-get-by-id", "page_url" => "get_payment_gateway/:id", "backend_url" => "payment-gateway/get/{id}"],
            //         ["name" => "payment-gateway-create", "page_url" => "add_payment_gateway", "backend_url" => "payment-gateway/store"],
            //         ["name" => "payment-gateway-edit", "page_url" => "edit_payment_gateway/:id", "backend_url" => "payment-gateway/update/{id}"],
            //         ["name" => "payment-gateway-delete", "page_url" => "delete_payment_gateway/:id", "backend_url" => "payment-gateway/destroy/{id}"],
            //     ]
            // ],

            // // // MembershipType Management
            // [
            //     "module" => "membershipType",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "membershipType-view", "page_url" => "membershipType", "backend_url" => "membership-type/get"],
            //         ["name" => "membershipType-get-by-id", "page_url" => "get_membershipType/:id", "backend_url" => "membership-type/get/{id}"],
            //         ["name" => "membershipType-create", "page_url" => "add_membershipType", "backend_url" => "membership-type/store"],
            //         ["name" => "membershipType-edit", "page_url" => "edit_membershipType/:id", "backend_url" => "membership-type/update/{id}"],
            //         ["name" => "membershipType-delete", "page_url" => "delete_membershipType/:id", "backend_url" => "membership-type/destroy/{id}"],
            //     ]
            // ],

            // // Integration Management
            // [
            //     "module" => "integration",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "integration-view", "page_url" => "integration", "backend_url" => "integration/get"],
            //         ["name" => "integration-get-by-id", "page_url" => "get_integration/:id", "backend_url" => "integration/get/{id}"],
            //         ["name" => "integration-create", "page_url" => "add_integration", "backend_url" => "integration/store"],
            //         ["name" => "integration-edit", "page_url" => "edit_integration/:id", "backend_url" => "integration/update/{id}"],
            //         ["name" => "integration-delete", "page_url" => "delete_integration/:id", "backend_url" => "integration/destroy/{id}"],
            //     ]
            // ],

            // Setting SMTP Management
            [
                "module" => "setting-smtp",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "setting-smtp-view", "page_url" => "setting-smtp", "backend_url" => "setting-smtp/get"],
                    ["name" => "setting-smtp-get-by-id", "page_url" => "get_setting-smtp/:id", "backend_url" => "setting-smtp/get/{id}"],
                    ["name" => "setting-smtp-create", "page_url" => "add_setting-smtp", "backend_url" => "setting-smtp/store"],
                    ["name" => "setting-smtp-edit", "page_url" => "edit_setting-smtp/:id", "backend_url" => "setting-smtp/update/{id}"],
                    ["name" => "setting-smtp-delete", "page_url" => "delete_setting-smtp/:id", "backend_url" => "setting-smtp/destroy/{id}"],
                ]
            ],
            
            // Setting Application Management
            [
                "module" => "setting-application",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "setting-application-view", "page_url" => "setting-application", "backend_url" => "setting-application/get"],
                    ["name" => "setting-application-get-by-id", "page_url" => "get_setting-application/:id", "backend_url" => "setting-application/get/{id}"],
                    ["name" => "setting-application-create", "page_url" => "add_setting-application", "backend_url" => "setting-application/store"],
                    ["name" => "setting-application-edit", "page_url" => "edit_setting-application/:id", "backend_url" => "setting-application/update/{id}"],
                    ["name" => "setting-application-delete", "page_url" => "delete_setting-application/:id", "backend_url" => "setting-application/destroy/{id}"],
                ]
            ],
   

            // // Organization Management
            // [
            //     "module" => "organization",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "organization-view", "page_url" => "organization", "backend_url" => "organization/get"],
            //         ["name" => "organization-get-by-id", "page_url" => "get_organization/:id", "backend_url" => "organization/get/{id}"],
            //         ["name" => "organization-create", "page_url" => "add_organization", "backend_url" => "organization/store"],
            //         ["name" => "organization-edit", "page_url" => "edit_organization/:id", "backend_url" => "organization/update/{id}"],
            //         ["name" => "organization-delete", "page_url" => "delete_organization/:id", "backend_url" => "organization/destroy/{id}"],
            //     ]
            // ],

            // Settings
            [
                "module" => "setting",
                "guard" => $guard,
                "permissions" => [
                    ["name" => "setting-view", "page_url" => "settings", "backend_url" => "settings/get"],
                    ["name" => "setting-edit", "page_url" => "settings", "backend_url" => "settings/update/{key}"],
                ]
            ],

            // // Form Validation Settings
            // [
            //     "module" => "formValidationSetting",
            //     "guard" => $guard,
            //     "permissions" => [
            //         ["name" => "form-validation-setting-view", "page_url" => "form-validation-settings", "backend_url" => "form-validation-settings/get"],
            //         ["name" => "form-validation-setting-edit", "page_url" => "form-validation-settings", "backend_url" => "form-validation-settings/update"],
            //     ]
            // ],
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
