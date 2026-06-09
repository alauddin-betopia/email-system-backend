<?php

namespace App\Http\Enums;

enum SystemMessages: string
{
    //Users
    case USER_FETCHED_SUCCESS = 'User Fetched successfully';
    case USER_CREATED_SUCCESS = 'User created successfully';
    case USER_UPDATED_SUCCESS = 'User updated successfully';
    case USER_DELETED_SUCCESS = 'User deleted successfully';
    case USER_NOT_FOUND = 'User not found';
    case USER_CREATION_FAILED = 'User creation failed';


        //Notifications
    case NOTIFICATION_FETCHED_SUCCESS = 'Notification Fetched successfully';
    case NOTIFICATION_CREATED_SUCCESS = 'Notification created successfully';
    case NOTIFICATION_UPDATED_SUCCESS = 'Notification updated successfully';
    case NOTIFICATION_DELETED_SUCCESS = 'Notification deleted successfully';
    case NOTIFICATION_NOT_FOUND = 'Notification not found';
    case NOTIFICATION_CREATION_FAILED = 'Notification creation failed';

        //ActivityLogs
    case ACTIVITYLOG_FETCHED_SUCCESS = 'ActivityLog Fetched successfully';
    case ACTIVITYLOG_CREATED_SUCCESS = 'ActivityLog created successfully';
    case ACTIVITYLOG_UPDATED_SUCCESS = 'ActivityLog updated successfully';
    case ACTIVITYLOG_DELETED_SUCCESS = 'ActivityLog deleted successfully';
    case ACTIVITYLOG_NOT_FOUND = 'ActivityLog not found';

        //Roles
    case ROLE_FETCHED_SUCCESS = 'Role Fetched successfully';
    case ROLE_CREATED_SUCCESS = 'Role created successfully';
    case ROLE_UPDATED_SUCCESS = 'Role updated successfully';
    case ROLE_DELETED_SUCCESS = 'Role deleted successfully';
    case ROLE_NOT_FOUND = 'Role not found';

        //Permissions
    case PERMISSION_FETCHED_SUCCESS = 'Permission Fetched successfully';
    case PERMISSION_CREATED_SUCCESS = 'Permission created successfully';
    case PERMISSION_UPDATED_SUCCESS = 'Permission updated successfully';
    case PERMISSION_DELETED_SUCCESS = 'Permission deleted successfully';
    case PERMISSION_NOT_FOUND = 'Permission not found';

        //UserLists
    case USERLIST_FETCHED_SUCCESS = 'UserList Fetched successfully';
    case USERLIST_CREATED_SUCCESS = 'UserList created successfully';
    case USERLIST_UPDATED_SUCCESS = 'UserList updated successfully';
    case USERLIST_DELETED_SUCCESS = 'UserList deleted successfully';
    case USERLIST_NOT_FOUND = 'UserList not found';


        //RoleHasPermissions
    case ROLEHASPERMISSION_FETCHED_SUCCESS = 'RoleHasPermission Fetched successfully';
    case ROLEHASPERMISSION_CREATED_SUCCESS = 'RoleHasPermission created successfully';
    case ROLEHASPERMISSION_UPDATED_SUCCESS = 'RoleHasPermission updated successfully';
    case ROLEHASPERMISSION_DELETED_SUCCESS = 'RoleHasPermission deleted successfully';
    case ROLEHASPERMISSION_NOT_FOUND = 'RoleHasPermission not found';


        //NotificationActivityLogs
    case NOTIFICATIONACTIVITYLOG_FETCHED_SUCCESS = 'NotificationActivityLogsDataView Fetched successfully';
    case NOTIFICATIONACTIVITYLOG_NOT_FOUND = 'NotificationActivityLogsDataView not found';

    case PANEL_FETCHED_SUCCESS = 'Panel Fetched successfully';
    case PANEL_CREATED_SUCCESS = 'Panel created successfully';
    case PANEL_UPDATED_SUCCESS = 'Panel updated successfully';
    case PANEL_DELETED_SUCCESS = 'Panel deleted successfully';
    case PANEL_NOT_FOUND = 'Panel not found';
    case PANEL_CREATION_FAILED = 'Panel creation failed';

    case MEMBERSHIPTYPE_FETCHED_SUCCESS = 'MembershipType Fetched successfully';
    case MEMBERSHIPTYPE_CREATED_SUCCESS = 'MembershipType created successfully';
    case MEMBERSHIPTYPE_UPDATED_SUCCESS = 'MembershipType updated successfully';
    case MEMBERSHIPTYPE_DELETED_SUCCESS = 'MembershipType deleted successfully';
    case MEMBERSHIPTYPE_NOT_FOUND = 'MembershipType not found';
    case MEMBERSHIPTYPE_CREATION_FAILED = 'MembershipType creation failed';


    case VOTERREGISTRATION_FETCHED_SUCCESS = 'VoterRegistration Fetched successfully';
    case VOTERREGISTRATION_CREATED_SUCCESS = 'VoterRegistration created successfully';
    case VOTERREGISTRATION_UPDATED_SUCCESS = 'VoterRegistration updated successfully';
    case VOTERREGISTRATION_DELETED_SUCCESS = 'VoterRegistration deleted successfully';
    case VOTERREGISTRATION_NOT_FOUND = 'VoterRegistration not found';
    case VOTERREGISTRATION_CREATION_FAILED = 'VoterRegistration creation failed';

    case PAYMENT_TRANSACTION_FETCHED_SUCCESS = 'Payment Transaction Fetched successfully';
    case PAYMENT_TRANSACTION_CREATED_SUCCESS = 'Payment Transaction created successfully';
    case PAYMENT_TRANSACTION_UPDATED_SUCCESS = 'Payment Transaction updated successfully';
    case PAYMENT_TRANSACTION_DELETED_SUCCESS = 'Payment Transaction deleted successfully';
    case PAYMENT_TRANSACTION_NOT_FOUND = 'Payment Transaction not found';
    case PAYMENT_TRANSACTION_CREATION_FAILED = 'Payment Transaction creation failed';

    case CANDIDATE_TYPE_FETCHED_SUCCESS = 'Candidate Type Fetched successfully';
    case CANDIDATE_TYPE_CREATED_SUCCESS = 'Candidate Type created successfully';
    case CANDIDATE_TYPE_UPDATED_SUCCESS = 'Candidate Type updated successfully';
    case CANDIDATE_TYPE_DELETED_SUCCESS = 'Candidate Type deleted successfully';
    case CANDIDATE_TYPE_NOT_FOUND = 'Candidate Type not found';
    case CANDIDATE_TYPE_CREATION_FAILED = 'Candidate Type creation failed';

    case CANDIDATE_FETCHED_SUCCESS = 'Candidate Fetched successfully';
    case CANDIDATE_CREATED_SUCCESS = 'Candidate created successfully';
    case CANDIDATE_UPDATED_SUCCESS = 'Candidate updated successfully';
    case CANDIDATE_DELETED_SUCCESS = 'Candidate deleted successfully';
    case CANDIDATE_NOT_FOUND = 'Candidate not found';
    case CANDIDATE_CREATION_FAILED = 'Candidate creation failed';

    case DEVICE_FETCHED_SUCCESS = 'Device Fetched successfully';
    case DEVICE_CREATED_SUCCESS = 'Device created successfully';
    case DEVICE_UPDATED_SUCCESS = 'Device updated successfully';
    case DEVICE_DELETED_SUCCESS = 'Device deleted successfully';
    case DEVICE_NOT_FOUND = 'Device not found';
    case DEVICE_CREATION_FAILED = 'Device creation failed';

    case BOOTH_FETCHED_SUCCESS = 'Booth Fetched successfully';
    case BOOTH_CREATED_SUCCESS = 'Booth created successfully';
    case BOOTH_UPDATED_SUCCESS = 'Booth updated successfully';
    case BOOTH_DELETED_SUCCESS = 'Booth deleted successfully';
    case BOOTH_NOT_FOUND = 'Booth not found';
    case BOOTH_CREATION_FAILED = 'Booth creation failed';

    case BOOTH_DEVICE_FETCHED_SUCCESS = 'Booth Device fetched successfully';
    case BOOTH_DEVICE_CREATED_SUCCESS = 'Booth Device created successfully';
    case BOOTH_DEVICE_UPDATED_SUCCESS = 'Booth Device updated successfully';
    case BOOTH_DEVICE_DELETED_SUCCESS = 'Booth Device deleted successfully';
    case BOOTH_DEVICE_NOT_FOUND = 'Booth Device not found';
    case BOOTH_DEVICE_CREATION_FAILED = 'Booth Device creation failed';

    case ELECTION_SETUP_FETCHED_SUCCESS = 'Election setup fetched successfully';
    case ELECTION_SETUP_CREATED_SUCCESS = 'Election setup created successfully';
    case ELECTION_SETUP_UPDATED_SUCCESS = 'Election setup updated successfully';
    case ELECTION_SETUP_DELETED_SUCCESS = 'Election setup deleted successfully';
    case ELECTION_SETUP_NOT_FOUND = 'Election setup not found';
    case ELECTION_SETUP_CREATION_FAILED = 'Election setup creation failed';

    case SIX_SECRET_KEY_CREATED_SEND = "Voter secret key sent successfully";
    case SIX_SECRET_KEY_CREATED = "Voter secret key created successfully";
    case EIGHT_SECRET_KEY_CREATED = "Voter ballot number activated";

    case VOTE_MANUAL_FETCHED_SUCCESS = 'Vote manual fetched successfully';
    case VOTE_MANUAL_CREATED_SUCCESS = 'Vote manual created successfully';
    case VOTE_MANUAL_UPDATED_SUCCESS = 'Vote manual updated successfully';
    case VOTE_MANUAL_DELETED_SUCCESS = 'Vote manual deleted successfully';
    case VOTE_MANUAL_NOT_FOUND = 'Vote manual not found';
    case VOTE_MANUAL_CREATION_FAILED = 'Vote manual creation failed';

    case BATCHIMPORT_FETCHED_SUCCESS = 'Batch Import Fetched successfully';
    case BATCHIMPORT_CREATED_SUCCESS = 'Batch Import created successfully';
    case BATCHIMPORT_UPDATED_SUCCESS = 'Batch Import updated successfully';
    case BATCHIMPORT_DELETED_SUCCESS = 'Batch Import deleted successfully';
    case BATCHIMPORT_NOT_FOUND = 'Batch Import not found';
    case BATCHIMPORT_CREATION_FAILED = 'Batch Import creation failed';

    case BATCHIMPORTDETAIL_FETCHED_SUCCESS = 'Batch Import Detail Fetched successfully';
    case BATCHIMPORTDETAIL_CREATED_SUCCESS = 'Batch Import Detail created successfully';
    case BATCHIMPORTDETAIL_UPDATED_SUCCESS = 'Batch Import Detail updated successfully';
    case BATCHIMPORTDETAIL_DELETED_SUCCESS = 'Batch Import Detail deleted successfully';
    case BATCHIMPORTDETAIL_NOT_FOUND = 'Batch Import Detail not found';
    case BATCHIMPORTDETAIL_CREATION_FAILED = 'Batch Import Detail creation failed';

    case METADATA_FETCHED_SUCCESS = 'Metadata Fetched successfully';
    case METADATA_CREATED_SUCCESS = 'Metadata created successfully';
    case METADATA_UPDATED_SUCCESS = 'Metadata updated successfully';
    case METADATA_DELETED_SUCCESS = 'Metadata deleted successfully';
    case METADATA_NOT_FOUND = 'Metadata not found';
    case METADATA_CREATION_FAILED = 'Metadata creation failed';

    case FORMVALIDATIONSETTING_FETCHED_SUCCESS = 'Form ValidationSetting Fetched successfully';
    case FORMVALIDATIONSETTING_CREATED_SUCCESS = 'Form ValidationSetting created successfully';
    case FORMVALIDATIONSETTING_UPDATED_SUCCESS = 'Form ValidationSetting updated successfully';
    case FORMVALIDATIONSETTING_DELETED_SUCCESS = 'Form ValidationSetting deleted successfully';
    case FORMVALIDATIONSETTING_NOT_FOUND = 'Form ValidationSetting not found';
    case FORMVALIDATIONSETTING_CREATION_FAILED = 'Form ValidationSetting creation failed';


    case MEMBERREGISTRATION_FETCHED_SUCCESS = 'Member Registration Fetched successfully';
    case MEMBERREGISTRATION_CREATED_SUCCESS = 'Member Registration created successfully';
    case MEMBERREGISTRATION_UPDATED_SUCCESS = 'Member Registration updated successfully';
    case MEMBERREGISTRATION_DELETED_SUCCESS = 'Member Registration deleted successfully';
    case MEMBERREGISTRATION_NOT_FOUND       = 'Member Registration not found';
    case MEMBERREGISTRATION_CREATION_FAILED = 'Member Registration creation failed';

    case PAYMENTGATEWAY_FETCHED_SUCCESS = 'PaymentGateway Fetched successfully';
    case PAYMENTGATEWAY_CREATED_SUCCESS = 'PaymentGateway created successfully';
    case PAYMENTGATEWAY_UPDATED_SUCCESS = 'PaymentGateway updated successfully';
    case PAYMENTGATEWAY_DELETED_SUCCESS = 'PaymentGateway deleted successfully';
    case PAYMENTGATEWAY_NOT_FOUND = 'PaymentGateway not found';
    case PAYMENTGATEWAY_CREATION_FAILED = 'PaymentGateway creation failed';

    case INTEGRATION_FETCHED_SUCCESS = 'Integration Fetched successfully';
    case INTEGRATION_CREATED_SUCCESS = 'Integration created successfully';
    case INTEGRATION_UPDATED_SUCCESS = 'Integration updated successfully';
    case INTEGRATION_DELETED_SUCCESS = 'Integration deleted successfully';
    case INTEGRATION_NOT_FOUND = 'Integration not found';
    case INTEGRATION_CREATION_FAILED = 'Integration creation failed';


    case ORGANIZATION_FETCHED_SUCCESS = 'Organization Fetched successfully';
    case ORGANIZATION_CREATED_SUCCESS = 'Organization created successfully';
    case ORGANIZATION_UPDATED_SUCCESS = 'Organization updated successfully';
    case ORGANIZATION_DELETED_SUCCESS = 'Organization deleted successfully';
    case ORGANIZATION_NOT_FOUND = 'Organization not found';
    case ORGANIZATION_CREATION_FAILED = 'Organization creation failed';

    case CONTACT_FETCHED_SUCCESS = 'Contact Fetched successfully';
    case CONTACT_CREATED_SUCCESS = 'Contact created successfully';
    case CONTACT_UPDATED_SUCCESS = 'Contact updated successfully';
    case CONTACT_DELETED_SUCCESS = 'Contact deleted successfully';
    case CONTACT_NOT_FOUND = 'Contact not found';
    case CONTACT_CREATION_FAILED = 'Contact creation failed';

    case COMPANY_FETCHED_SUCCESS = 'Company Fetched successfully';
    case COMPANY_CREATED_SUCCESS = 'Company created successfully';
    case COMPANY_UPDATED_SUCCESS = 'Company updated successfully';
    case COMPANY_DELETED_SUCCESS = 'Company deleted successfully';
    case COMPANY_NOT_FOUND = 'Company not found';
    case COMPANY_CREATION_FAILED = 'Company creation failed';

    case BRANCH_FETCHED_SUCCESS = 'Branch Fetched successfully';
    case BRANCH_CREATED_SUCCESS = 'Branch created successfully';
    case BRANCH_UPDATED_SUCCESS = 'Branch updated successfully';
    case BRANCH_DELETED_SUCCESS = 'Branch deleted successfully';
    case BRANCH_NOT_FOUND = 'Branch not found';
    case BRANCH_CREATION_FAILED = 'Branch creation failed';

    case DEPARTMENT_FETCHED_SUCCESS = 'Department Fetched successfully';
    case DEPARTMENT_CREATED_SUCCESS = 'Department created successfully';
    case DEPARTMENT_UPDATED_SUCCESS = 'Department updated successfully';
    case DEPARTMENT_DELETED_SUCCESS = 'Department deleted successfully';
    case DEPARTMENT_NOT_FOUND = 'Department not found';
    case DEPARTMENT_CREATION_FAILED = 'Department creation failed';

    case DESIGNATION_FETCHED_SUCCESS = 'Designation Fetched successfully';
    case DESIGNATION_CREATED_SUCCESS = 'Designation created successfully';
    case DESIGNATION_UPDATED_SUCCESS = 'Designation updated successfully';
    case DESIGNATION_DELETED_SUCCESS = 'Designation deleted successfully';
    case DESIGNATION_NOT_FOUND = 'Designation not found';
    case DESIGNATION_CREATION_FAILED = 'Designation creation failed';

    case EMAILTEMPLATE_FETCHED_SUCCESS = 'Email Template Fetched successfully';
    case EMAILTEMPLATE_CREATED_SUCCESS = 'Email Template created successfully';
    case EMAILTEMPLATE_UPDATED_SUCCESS = 'Email Template updated successfully';
    case EMAILTEMPLATE_DELETED_SUCCESS = 'Email Template deleted successfully';
    case EMAILTEMPLATE_NOT_FOUND = 'Email Template not found';
    case EMAILTEMPLATE_CREATION_FAILED = 'Email Template creation failed';

    case CAMPAIGN_FETCHED_SUCCESS = 'Campaign Fetched successfully';
    case CAMPAIGN_CREATED_SUCCESS = 'Campaign created successfully';
    case CAMPAIGN_UPDATED_SUCCESS = 'Campaign updated successfully';
    case CAMPAIGN_DELETED_SUCCESS = 'Campaign deleted successfully';
    case CAMPAIGN_NOT_FOUND = 'Campaign not found';
    case CAMPAIGN_CREATION_FAILED = 'Campaign creation failed';

    case CONTACTGROUP_FETCHED_SUCCESS = 'Contact Group Fetched successfully';
    case CONTACTGROUP_CREATED_SUCCESS = 'Contact Group created successfully';
    case CONTACTGROUP_UPDATED_SUCCESS = 'Contact Group updated successfully';
    case CONTACTGROUP_DELETED_SUCCESS = 'Contact Group deleted successfully';
    case CONTACTGROUP_NOT_FOUND = 'Contact Group not found';
    case CONTACTGROUP_CREATION_FAILED = 'Contact Group creation failed';

    case EMAIL_FETCHED_SUCCESS = 'Email Fetched successfully';
    case EMAIL_CREATED_SUCCESS = 'Email created successfully';
    case EMAIL_UPDATED_SUCCESS = 'Email updated successfully';
    case EMAIL_DELETED_SUCCESS = 'Email deleted successfully';
    case EMAIL_NOT_FOUND = 'Email not found';
    case EMAIL_CREATION_FAILED = 'Email creation failed';

    case SETTING_FETCHED_SUCCESS = 'Setting Fetched successfully';
    case SETTING_CREATED_SUCCESS = 'Setting created successfully';
    case SETTING_UPDATED_SUCCESS = 'Setting updated successfully';
    case SETTING_DELETED_SUCCESS = 'Setting deleted successfully';
    case SETTING_NOT_FOUND = 'Setting not found';
    case SETTING_CREATION_FAILED = 'Setting creation failed';

    case SETTINGSMTP_FETCHED_SUCCESS = 'Setting Smtp Fetched successfully';
    case SETTINGSMTP_CREATED_SUCCESS = 'Setting Smtp created successfully';
    case SETTINGSMTP_UPDATED_SUCCESS = 'Setting Smtp updated successfully';
    case SETTINGSMTP_DELETED_SUCCESS = 'Setting Smtp deleted successfully';
    case SETTINGSMTP_NOT_FOUND = 'Setting Smtp not found';
    case SETTINGSMTP_CREATION_FAILED = 'Setting Smtp creation failed';
    case SETTINGAPPLICATION_FETCHED_SUCCESS = 'SettingApplication Fetched successfully';
    case SETTINGAPPLICATION_CREATED_SUCCESS = 'SettingApplication created successfully';
    case SETTINGAPPLICATION_UPDATED_SUCCESS = 'SettingApplication updated successfully';
    case SETTINGAPPLICATION_DELETED_SUCCESS = 'SettingApplication deleted successfully';
    case SETTINGAPPLICATION_NOT_FOUND = 'SettingApplication not found';
    case SETTINGAPPLICATION_CREATION_FAILED = 'SettingApplication creation failed';
}
