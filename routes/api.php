<?php

use App\Http\Controllers\api\v1\BranchController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\api\v1\RoleController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\api\v1\DashboardController;
use App\Http\Controllers\api\v1\PermissionController;
use App\Http\Controllers\api\v1\ActivityLogController;
use App\Http\Controllers\api\v1\NotificationController;
use App\Http\Controllers\api\v1\ElectionSetupController;
use App\Http\Controllers\api\v1\RoleHasPermissionController;
use App\Http\Controllers\api\v1\StatusController;
use App\Http\Controllers\api\v1\DatabaseBackupController;
use App\Http\Controllers\api\v1\BatchImportController;
use App\Http\Controllers\api\v1\BatchImportDetailController;
use App\Http\Controllers\api\v1\CampaignController;
use App\Http\Controllers\api\v1\CompanyController;
use App\Http\Controllers\api\v1\FormValidationSettingController;
use App\Http\Controllers\api\v1\IntegrationController;
use App\Http\Controllers\api\v1\SettingController;
use App\Http\Controllers\api\v1\OrganizationController;
use App\Http\Controllers\api\v1\ContactController;
use App\Http\Controllers\api\v1\ContactGroupController;
use App\Http\Controllers\api\v1\DepartmentController;
use App\Http\Controllers\api\v1\DesignationController;
use App\Http\Controllers\api\v1\EmailController;
use App\Http\Controllers\api\v1\EmailTemplateController;
use App\Http\Controllers\api\v1\SettingApplicationController;
use App\Http\Controllers\api\v1\SettingSmtpController;
// use App\Http\Controllers\AwsTestController;

Route::prefix('v1')->group(function () {

    // Route::get('test-aws-ses', [AwsTestController::class, 'testSesConnection']);

    Route::get('campaign/download/{campaignId}/{filename}', [CampaignController::class, 'download'])->name('campaign/download');
    Route::get('email/download/{emailId}/{attachmentId}', [EmailController::class, 'download'])->name('email/download');

    // Auth Routes
    Route::post('user/test', [UserController::class, 'test']);
    Route::post('user/login', [AuthController::class, 'login']);
    Route::post('user/userLogin', [AuthController::class, 'user_login']);

    Route::get('user/validateToken', [UserController::class, 'validate_token']);


    // Existing login route, now initiates OTP process

    // New route for OTP verification
    Route::post('user/verify-otp', [AuthController::class, 'verifyOtp']);

    Route::post('user/resend-otp', [AuthController::class, 'resendOtp']);


    // NotificationController start
    Route::post('notifications/send', [NotificationController::class, 'send']);
    // Route::get('devices', [DeviceController::class, 'index']);

    Route::post('status', [StatusController::class, 'getAllStatusByVoterId']);

    // Route::get('election-setup/get/{id}', [ElectionSetupController::class, 'show'])->name('election-setup/getData/{id}');

    // Route::post('vote/count/ballot', [ElectionSetupController::class, 'countVotesByBallot'])->name('vote.count.ballot');


    Route::middleware(['auth:api', 'hasRole'])->group(function () {

        ///////ContactController start///////
        Route::get('contacts/get', [ContactController::class, 'index'])->name('contacts/getData')->middleware('permission:contact-view');
        Route::get('contacts/get/{id}', [ContactController::class, 'show'])->name('contacts/getData/{id}')->middleware('permission:contact-view');
        Route::post('contacts/store', [ContactController::class, 'store'])->name('contacts/store')->middleware('permission:contact-create');
        Route::put('contacts/update/{id}', [ContactController::class, 'update'])->name('contacts/update/{id}')->middleware('permission:contact-edit');
        Route::delete('contacts/destroy/{id}', [ContactController::class, 'destroy'])->name('contacts/destroy/{id}')->middleware('permission:contact-delete');
        Route::post('contacts/bulk-destroy', [ContactController::class, 'bulkDelete'])->name('contacts/bulkDestroy')->middleware('permission:contact-delete');
        Route::post('contacts/restore', [ContactController::class, 'restoreAll'])->name('contacts/restoreAll')->middleware('permission:contact-delete');
        ///////ContactController end///////

        ///////CompanyController start///////
        Route::get('company/get', [CompanyController::class, 'index'])->name('company/getData')->middleware('permission:company-view');
        Route::get('company/get/{id}', [CompanyController::class, 'show'])->name('company/getData/{id}')->middleware('permission:company-view');
        Route::post('company/store', [CompanyController::class, 'store'])->name('company/store')->middleware('permission:company-create');
        Route::put('company/update/{id}', [CompanyController::class, 'update'])->name('company/update/{id}')->middleware('permission:company-edit');
        Route::delete('company/destroy/{id}', [CompanyController::class, 'destroy'])->name('company/destroy/{id}')->middleware('permission:company-delete');
        ///////CompanyController end///////

        ///////BranchController start///////
        Route::get('branch/get', [BranchController::class, 'index'])->name('branch/getData')->middleware('permission:branch-view');
        Route::get('branch/get/{id}', [BranchController::class, 'show'])->name('branch/getData/{id}')->middleware('permission:branch-view');
        Route::post('branch/store', [BranchController::class, 'store'])->name('branch/store')->middleware('permission:branch-create');
        Route::put('branch/update/{id}', [BranchController::class, 'update'])->name('branch/update/{id}')->middleware('permission:branch-edit');
        Route::delete('branch/destroy/{id}', [BranchController::class, 'destroy'])->name('branch/destroy/{id}')->middleware('permission:branch-delete');
        ///////BranchController end///////

        ///////DepartmentController start///////
        Route::get('department/get', [DepartmentController::class, 'index'])->name('department/getData')->middleware('permission:department-view');
        Route::get('department/get/{id}', [DepartmentController::class, 'show'])->name('department/getData/{id}')->middleware('permission:department-view');
        Route::post('department/store', [DepartmentController::class, 'store'])->name('department/store')->middleware('permission:department-create');
        Route::put('department/update/{id}', [DepartmentController::class, 'update'])->name('department/update/{id}')->middleware('permission:department-edit');
        Route::delete('department/destroy/{id}', [DepartmentController::class, 'destroy'])->name('department/destroy/{id}')->middleware('permission:department-delete');
        ///////DepartmentController end///////

        ///////DesignationController start///////
        Route::get('designation/get', [DesignationController::class, 'index'])->name('designation/getData')->middleware('permission:designation-view');
        Route::get('designation/get/{id}', [DesignationController::class, 'show'])->name('designation/getData/{id}')->middleware('permission:designation-view');
        Route::post('designation/store', [DesignationController::class, 'store'])->name('designation/store')->middleware('permission:designation-create');
        Route::put('designation/update/{id}', [DesignationController::class, 'update'])->name('designation/update/{id}')->middleware('permission:designation-edit');
        Route::delete('designation/destroy/{id}', [DesignationController::class, 'destroy'])->name('designation/destroy/{id}')->middleware('permission:designation-delete');
        ///////DesignationController end///////

        ///////EmailTemplateController start///////
        Route::get('email-template/get', [EmailTemplateController::class, 'index'])->name('email-template/getData')->middleware('permission:email-template-view');
        Route::get('email-template/get/{id}', [EmailTemplateController::class, 'show'])->name('email-template/getData/{id}')->middleware('permission:email-template-view');
        Route::post('email-template/store', [EmailTemplateController::class, 'store'])->name('email-template/store')->middleware('permission:email-template-create');
        Route::put('email-template/update/{id}', [EmailTemplateController::class, 'update'])->name('email-template/update/{id}')->middleware('permission:email-template-edit');
        Route::delete('email-template/destroy/{id}', [EmailTemplateController::class, 'destroy'])->name('email-template/destroy/{id}')->middleware('permission:email-template-delete');
        Route::get('email-template/{id}/versions', [EmailTemplateController::class, 'versions'])->name('email-template/versions')->middleware('permission:email-template-view');
        Route::get('email-template/{templateId}/versions/{versionId}', [EmailTemplateController::class, 'showVersion'])->name('email-template/versions/show')->middleware('permission:email-template-view');
        Route::post('email-template/{templateId}/versions/{versionId}/restore', [EmailTemplateController::class, 'restoreVersion'])->name('email-template/versions/restore')->middleware('permission:email-template-edit');
        Route::delete('email-template/{id}/versions', [EmailTemplateController::class, 'deleteVersionHistory'])->name('email-template/versions/delete')->middleware('permission:email-template-edit');
        Route::delete('email-template/{templateId}/versions/{versionId}', [EmailTemplateController::class, 'deleteVersion'])->name('email-template/versions/delete-single')->middleware('permission:email-template-edit');
        ///////EmailTemplateController end///////

        ///////ContactGroupController start///////
        Route::get('contact-group/get', [ContactGroupController::class, 'index'])->name('contact-group/getData')->middleware('permission:contact-group-view');
        Route::get('contact-group/get/{id}', [ContactGroupController::class, 'show'])->name('contact-group/getData/{id}')->middleware('permission:contact-group-view');
        Route::post('contact-group/store', [ContactGroupController::class, 'store'])->name('contact-group/store')->middleware('permission:contact-group-create');
        Route::put('contact-group/update/{id}', [ContactGroupController::class, 'update'])->name('contact-group/update/{id}')->middleware('permission:contact-group-edit');
        Route::delete('contact-group/destroy/{id}', [ContactGroupController::class, 'destroy'])->name('contact-group/destroy/{id}')->middleware('permission:contact-group-delete');
        ///////ContactGroupController end///////

        ///////EmailController start///////
        Route::get('email/get', [EmailController::class, 'index'])->name('email/getData')->middleware('permission:email-view');
        Route::get('email/get/{id}', [EmailController::class, 'show'])->name('email/getData/{id}')->middleware('permission:email-view');
        Route::get('email/show-recipients/{id}', [EmailController::class, 'showCampaignRecipients'])->name('email/showCampaignRecipients/{id}')->middleware('permission:email-view');
        Route::get('email/get-recipients/{id}', [EmailController::class, 'get_recipients'])->name('email/get-recipientsData/{id}')->middleware('permission:email-view');
        Route::post('email/store', [EmailController::class, 'store'])->name('email/store')->middleware('permission:email-create');
        Route::put('email/update/{id}', [EmailController::class, 'update'])->name('email/update/{id}')->middleware('permission:email-edit');
        Route::delete('email/destroy/{id}', [EmailController::class, 'destroy'])->name('email/destroy/{id}')->middleware('permission:email-delete');
        Route::post('email/summarize', [EmailController::class, 'summarize'])->name('email/summarize')
            ->middleware(['permission:email-view', 'ai-rate-limit', 'ai-feature-toggle']);

        Route::post('email/generate-reply', [EmailController::class, 'generateReply'])->name('email/generate-reply')
            ->middleware(['permission:email-view', 'ai-rate-limit', 'ai-feature-toggle']);

        Route::post('email/rewrite', [EmailController::class, 'rewrite'])->name('email/rewrite')
            ->middleware(['permission:email-create', 'ai-rate-limit', 'ai-feature-toggle']);

        Route::post('email/compose', [EmailController::class, 'compose'])->name('email/compose')
            ->middleware(['permission:email-create', 'ai-rate-limit', 'ai-feature-toggle']);

        Route::post('email/generate-subject', [EmailController::class, 'generateSubject'])->name('email/generate-subject')
            ->middleware(['permission:email-create', 'ai-rate-limit', 'ai-feature-toggle']);
        // Email preview, spam-check and test-send endpoints
        Route::post('email/preview', [EmailController::class, 'preview'])->name('email/preview')->middleware(['permission:email-view','throttle:20,1']);
        Route::post('email/spam-check', [EmailController::class, 'spamCheck'])->name('email/spam-check')->middleware(['permission:email-view','throttle:20,1']);
        Route::post('email/test-send', [EmailController::class, 'testSend'])->name('email/test-send')->middleware(['permission:email-create','throttle:5,1']);
        ///////EmailController end///////

        ///////Campaign Controller start///////
        Route::get('campaign/get', [CampaignController::class, 'index'])->name('campaign/getData')->middleware('permission:campaign-view');
        Route::get('campaign/get/{id}', [CampaignController::class, 'show'])->name('campaign/getData/{id}')->middleware('permission:campaign-view');
        Route::get('campaign/show-campaign-recipients/{id}', [CampaignController::class, 'showCampaignRecipients'])->name('campaign/showCampaignRecipients/{id}')->middleware('permission:campaign-view');
        Route::post('campaign/store', [CampaignController::class, 'store'])->name('campaign/store')->middleware('permission:campaign-create');
        Route::post('campaign-recipients-store/{campaign}', [CampaignController::class, 'storeRecipients'])->name('campaign/storeRecipients')->middleware('permission:campaign-create');
        Route::post('campaign-schedule-store/{campaign}', [CampaignController::class, 'storeSchedule'])->name('campaign/storeSchedule')->middleware('permission:campaign-create');
        Route::post('campaign-schedule-update/{campaign}', [CampaignController::class, 'updateSchedule'])->name('campaign/updateSchedule')->middleware('permission:campaign-create');
        Route::put('campaign/update/{id}', [CampaignController::class, 'update'])->name('campaign/update/{id}')->middleware('permission:campaign-edit');
        Route::delete('campaign/destroy/{id}', [CampaignController::class, 'destroy'])->name('campaign/destroy/{id}')->middleware('permission:campaign-delete');

        ///////Campaign Controller end///////

        // ///////PaymentGatewayController start///////
        // Route::get('payment-gateway/get', [PaymentGatewayController::class, 'index'])->name('payment-gateway/getData')->middleware('permission:payment-gateway-view');
        // Route::get('payment-gateway/get/{id}', [PaymentGatewayController::class, 'show'])->name('payment-gateway/getData/{id}')->middleware('permission:payment-gateway-view');
        // Route::post('payment-gateway/store', [PaymentGatewayController::class, 'store'])->name('payment-gateway/store')->middleware('permission:payment-gateway-create');
        // Route::put('payment-gateway/update/{id}', [PaymentGatewayController::class, 'update'])->name('payment-gateway/update/{id}')->middleware('permission:payment-gateway-edit');
        // Route::delete('payment-gateway/destroy/{id}', [PaymentGatewayController::class, 'destroy'])->name('payment-gateway/destroy/{id}')->middleware('permission:payment-gateway-delete');
        ///////PaymentGatewayController end///////


        // ///////MembershipTypeController start///////
        // Route::get('membership-types/get', [MembershipTypeController::class, 'index'])->name('membershipTypes/getData');
        // Route::get('membership-types/get/{id}', [MembershipTypeController::class, 'show'])->name('membershipTypes/getData/{id}');
        // Route::post('membership-types/store', [MembershipTypeController::class, 'store'])->name('membershipTypes/store');
        // Route::put('membership-types/update/{id}', [MembershipTypeController::class, 'update'])->name('membershipTypes/update/{id}');
        // Route::delete('membership-types/destroy/{id}', [MembershipTypeController::class, 'destroy'])->name('membershipTypes/destroy/{id}');

        /////// Auth & Me ///////
        Route::post('user/logout', [AuthController::class, 'logout'])->name('user/logout');
        Route::get('user/me', [AuthController::class, 'me']);

        /////// Permission Management ///////
        Route::get('permissions/get', [PermissionController::class, 'index'])->name('permissions/get')->middleware('permission:permission-view');
        Route::get('permissions/get/{id}', [PermissionController::class, 'show'])->middleware('permission:permission-view');
        Route::post('permissions/store', [PermissionController::class, 'store'])->middleware('permission:permission-view');
        Route::post('permissions/createCrudPermissions', [PermissionController::class, 'create_crud_permissions'])->middleware('permission:permission-view');

        /////// Role Has Permission ///////
        Route::get('roleHasPermissions/get', [RoleHasPermissionController::class, 'index'])->middleware('permission:roleHasPermission-view');
        Route::get('roleHasPermissions/get-by-role-id/{role_id}', [RoleHasPermissionController::class, 'getDataByRoleId'])->middleware('permission:roleHasPermission-view');
        Route::put('roleHasPermissions/syncRolePermissions/{role_id}', [RoleHasPermissionController::class, 'syncRolePermissions'])->middleware('permission:roleHasPermission-sync');

        /////// Role Controller ///////
        Route::get('roles/get', [RoleController::class, 'index'])->middleware('permission:role-view');
        Route::post('roles/store', [RoleController::class, 'store'])->middleware('permission:role-create');
        Route::put('roles/update/{id}', [RoleController::class, 'update'])->middleware('permission:role-edit');
        Route::delete('roles/destroy/{id}', [RoleController::class, 'destroy'])->middleware('permission:role-delete');

        /////// Dashboard & Logs ///////
        Route::get('dashboard/get', [DashboardController::class, 'index'])->middleware('permission:dashboard-view');
        Route::get('activity-logs/get', [ActivityLogController::class, 'index'])->middleware('permission:activity-log-view');


        // batch import
        Route::get('batch-import/get', [BatchImportController::class, 'index'])->name('batch-import.index')->middleware('permission:batch-import-view');
        Route::get('batch-import/get/{id}', [BatchImportController::class, 'show'])->name('batch-import.show')->middleware('permission:batch-import-view');
        Route::get('batch-import/detail/{id}', [BatchImportController::class, 'detail'])->name('batch-import.detail')->middleware('permission:batch-import-view');
        Route::post('batch-import/store', [BatchImportController::class, 'store'])->name('batch-import.store')->middleware('permission:batch-import-create');
        Route::post('batch-import/upload', [BatchImportController::class, 'upload'])->name('batch-import.upload')->middleware('permission:batch-import-create');
        Route::put('batch-import/update/{id}', [BatchImportController::class, 'update'])->name('batch-import.update')->middleware('permission:batch-import-edit');
        Route::delete('batch-import/{id}', [BatchImportController::class, 'destroy'])->name('batch-import.destroy')->middleware('permission:batch-import-delete');
        Route::post('batch-import/migrate', [BatchImportController::class, 'migrateBatch'])->name('batch-import.migrateBatch')->middleware('permission:batch-import-migrate');


        // batch import Detail
        Route::get('batch-import-detail/get', [BatchImportDetailController::class, 'index'])->name('batch-import-detail.index')->middleware('permission:batch-import-view');
        Route::get('batch-import-detail/get/{id}', [BatchImportDetailController::class, 'show'])->name('batch-import-detail.show')->middleware('permission:batch-import-view');
        Route::get('batch-import-detail/detail/{id}', [BatchImportDetailController::class, 'detail'])->name('batch-import-detail.detail')->middleware('permission:batch-import-view');
        Route::post('batch-import-detail/store', [BatchImportDetailController::class, 'store'])->name('batch-import-detail.store')->middleware('permission:batch-import-create');
        Route::post('batch-import-detail/upload', [BatchImportDetailController::class, 'upload'])->name('batch-import-detail.upload')->middleware('permission:batch-import-create');
        Route::patch('batch-import-detail/update/{id}', [BatchImportDetailController::class, 'update'])->name('batch-import-detail.update')->middleware('permission:batch-import-edit');
        Route::delete('batch-import-detail/{id}', [BatchImportDetailController::class, 'destroy'])->name('batch-import-detail.destroy')->middleware('permission:batch-import-delete');


        /////// User Management ///////
        Route::get('users/get', [UserController::class, 'index'])->middleware('permission:user-view');
        Route::get('users/get/{id}', [UserController::class, 'show'])->middleware('permission:user-get-by-id');
        Route::post('users/store', [UserController::class, 'store'])->middleware('permission:user-create');
        Route::patch('users/update/{id}', [UserController::class, 'update'])->middleware('permission:user-edit');
        Route::delete('users/destroy/{id}', [UserController::class, 'destroy'])->middleware('permission:user-delete');

        ///////IntegrationController start///////
        Route::get('integration/get', [IntegrationController::class, 'index'])->name('integration/getData')->middleware('permission:integration-view');
        Route::get('integration/get/{id}', [IntegrationController::class, 'show'])->name('integration/getData/{id}')->middleware('permission:integration-view');
        Route::post('integration/store', [IntegrationController::class, 'store'])->name('integration/store')->middleware('permission:integration-create');
        Route::put('integration/update/{id}', [IntegrationController::class, 'update'])->name('integration/update/{id}')->middleware('permission:integration-edit');
        Route::delete('integration/destroy/{id}', [IntegrationController::class, 'destroy'])->name('integration/destroy/{id}')->middleware('permission:integration-delete');
        ///////IntegrationController end///////

        ///////SettingSmtpController start///////
        Route::get('setting-smtp/get', [SettingSmtpController::class, 'index'])->name('setting-smtp/getData')->middleware('permission:setting-smtp-view');
        Route::get('setting-smtp/get/{id}', [SettingSmtpController::class, 'show'])->name('setting-smtp/getData/{id}')->middleware('permission:setting-smtp-view');
        Route::post('setting-smtp/store', [SettingSmtpController::class, 'store'])->name('setting-smtp/store')->middleware('permission:setting-smtp-create');
        Route::patch('setting-smtp/update/{id}', [SettingSmtpController::class, 'update'])->name('setting-smtp/update/{id}')->middleware('permission:setting-smtp-edit');
        Route::delete('setting-smtp/destroy/{id}', [SettingSmtpController::class, 'destroy'])->name('setting-smtp/destroy/{id}')->middleware('permission:setting-smtp-delete');
        ///////SettingSmtpController end///////

        ///////SettingApplicationController start///////
        Route::get('setting-application/get', [SettingApplicationController::class, 'index'])->name('setting-application/getData')->middleware('permission:setting-application-view');
        Route::get('setting-application/get/{id}', [SettingApplicationController::class, 'show'])->name('setting-application/getData/{id}')->middleware('permission:setting-application-view');
        Route::post('setting-application/store', [SettingApplicationController::class, 'store'])->name('setting-application/store')->middleware('permission:setting-application-create');
        Route::put('setting-application/update/{id}', [SettingApplicationController::class, 'update'])->name('setting-application/update/{id}')->middleware('permission:setting-application-edit');
        Route::delete('setting-application/destroy/{id}', [SettingApplicationController::class, 'destroy'])->name('setting-application/destroy/{id}')->middleware('permission:setting-application-delete');
        ///////SettingApplicationController end///////

        // ///////OrganizationController start///////
        // Route::get('organization/get', [OrganizationController::class, 'index'])->name('organization/getData')->middleware('permission:organization-view');
        // Route::get('organization/get/{id}', [OrganizationController::class, 'show'])->name('organization/getData/{id}')->middleware('permission:organization-view');
        // Route::post('organization/store', [OrganizationController::class, 'store'])->name('organization/store')->middleware('permission:organization-create');
        // Route::put('organization/update/{id}', [OrganizationController::class, 'update'])->name('organization/update/{id}')->middleware('permission:organization-edit');
        // Route::delete('organization/destroy/{id}', [OrganizationController::class, 'destroy'])->name('organization/destroy/{id}')->middleware('permission:organization-delete');
        // ///////OrganizationController end///////


        /////// Database Backup ///////
        Route::post('backup/trigger', [DatabaseBackupController::class, 'triggerManual'])->middleware('permission:backup-create');
        Route::get('backup/get', [DatabaseBackupController::class, 'index'])->middleware('permission:backup-view');
        Route::get('backup/get/{id}', [DatabaseBackupController::class, 'show'])->middleware('permission:backup-view');
        Route::delete('backup/destroy/{id}', [DatabaseBackupController::class, 'destroy'])->middleware('permission:backup-delete');
        Route::get('backup/download/{id}', [DatabaseBackupController::class, 'download'])->middleware('permission:backup-download');
        Route::get('backup/schedule', [DatabaseBackupController::class, 'getSchedule'])->middleware('permission:backup-schedule-manage');
        Route::post('backup/schedule', [DatabaseBackupController::class, 'updateSchedule'])->middleware('permission:backup-schedule-manage');

        /////// Form Validation Example ///////
        Route::get('form-validation-settings/get', [FormValidationSettingController::class, 'index'])->middleware('permission:form-validation-setting-view');
        Route::get('form-validation-settings/get/{model_name}', [FormValidationSettingController::class, 'getByModel'])->middleware('permission:form-validation-setting-view');
        Route::put('form-validation-settings/update', [FormValidationSettingController::class, 'updateByModelAndField'])->middleware('permission:form-validation-setting-edit');
    });

    // Route::post('stripe/webhook', [VoterRegistrationController::class, 'handleWebhook']);

    // Route::post('/stripe/webhook', function (\Illuminate\Http\Request $request) {
    //     $rawPayload = $request->getContent();
    //     $sigHeader = $request->header('Stripe-Signature');

    //     app(\App\PaymentGateways\StripeGateway::class)->handleWebhook($rawPayload, $sigHeader);

    //     return response('ok', 200);
    // });

    // Route::post('stripe/webhook', function (\Illuminate\Http\Request $request) {
    //     $rawPayload = $request->getContent();
    //     $sigHeader = $request->header('Stripe-Signature');

    //     // Defer instantiation safely
    //     $stripeGateway = new \App\PaymentGateways\StripeGateway();
    //     $stripeGateway->handleWebhook($rawPayload, $sigHeader);

    //     return response('ok', 200);
    // });

    // Public route to get panels
    Route::get('settings/get-root', [SettingController::class, 'index_root']);
});

// Public routes — no auth required
Route::get('v1/email/track-open/{entityType}/{entityId}/{recipientId}', [EmailController::class, 'trackOpen']);
Route::post('v1/email/webhooks/brevo', [EmailController::class, 'handleBrevoWebhook']);
