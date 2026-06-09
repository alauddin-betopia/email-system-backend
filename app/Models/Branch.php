<?php
namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Branch extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'code',
        'uuid',
        'name',
        'address',
        'company_id'
    ];
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    protected static function booted()
    {
        // Log::info('Branch Global Scope Triggered', [
        //     'auth_check'        => auth()->check(),
        //     'user_id'           => auth()->user()?->id,
        //     'is_super_admin'    => auth()->user()?->isSuperAdmin(),
        //     'user_company_id'   => auth()->user()?->company_id,
        // ]);

        // ✅ Global scope: only show current user's company data if not super admin
        static::addGlobalScope('company', function ($query) {
            if (!auth()->user()?->isSuperAdmin()) {
                $query->where('company_id', auth()->user()->company_id);
            }
        });
    }

    // protected static function booted()
    // {
    //     // ✅ Global scope: only show current user's company data if not super admin
    //     static::addGlobalScope('company', function ($query) {
    //         if (!auth()->user()?->isSuperAdmin()) {
    //             $query->where('company_id', auth()->user()->company_id);
    //         }
    //     });

    //     // ✅ Auto-fill created_by, updated_by, and company_id on create
    //     static::creating(function ($model) {
    //         if (Auth::check()) {
    //             $model->created_by = Auth::id();
    //             $model->updated_by = Auth::id();

    //             // Auto assign company_id if user is NOT super admin
    //             if (!$model->company_id && !auth()->user()->isSuperAdmin()) {
    //                 $model->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });

    //     // ✅ Auto-fill updated_by on update
    //     static::updating(function ($model) {
    //         if (Auth::check()) {
    //             $model->updated_by = Auth::id();

    //             // Optional: prevent non-super-admin from changing company
    //             if (!auth()->user()->isSuperAdmin()) {
    //                 $model->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });
    // }
}
