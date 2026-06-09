<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Storage Disk
    |--------------------------------------------------------------------------
    |
    | The filesystem disk where backup files will be stored.
    | Can be 'local', 's3', or any disk defined in filesystems.php.
    |
    */
    'disk' => env('BACKUP_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Retention
    |--------------------------------------------------------------------------
    |
    | Default retention period for backups when no schedule is configured.
    | Format: {number}_{days|months} e.g., 7_days, 30_days, 1_month, 12_months
    |
    */
    'default_retention' => env('DEFAULT_PRUNE_OLD_BACKUP', '30_days'),
];
