<?php
namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class SettingApplication extends Model
{
    // use SoftDeletes;
    protected $table = 'settings_application';
    protected $fillable = [
        'app_name',
        'app_title',
        'app_email',
        'app_phone',
        'app_address',
        'app_description',
        'app_logo',
        'app_favicon',
        // 'mail_mailer',
        // 'mail_host',
        // 'mail_port',
        // 'mail_username',
        // 'mail_password',
        // 'mail_encryption',
        // 'mail_from_address',
        // 'mail_from_name',
        'company_id'
    ];

    // protected static function booted()
    // {
    //     if (!app()->runningInConsole() && Schema::hasTable('settings')) {
    //         static::addGlobalScope('company', function ($query) {
    //             $user = auth()->user();
    //             if ($user && !$user->isSuperAdmin()) {
    //                 $query->where('company_id', $user->company_id);
    //             }
    //         });
    //     }
    // }

    // // ==========================
    // // Boot method
    // // ==========================
    protected static function booted()
    {
        static::addGlobalScope('company', function ($query) {
            if (!auth()->user()?->isSuperAdmin()) {
                $query->where('company_id', auth()->user()->company_id);
            }
        });
    }
}
