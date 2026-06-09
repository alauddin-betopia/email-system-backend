<?php
namespace App\Models;

use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designation extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'code',
        'uuid',
        'name',
        'description',
        'company_id'
    ];


    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }


    // ==========================
    // Boot method
    // ==========================
    protected static function booted()
    {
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

    //             if (!$model->company_id && !auth()->user()->isSuperAdmin()) {
    //                 $model->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });

    //     // ✅ Auto-fill updated_by on update
    //     static::updating(function ($model) {
    //         if (Auth::check()) {
    //             $model->updated_by = Auth::id();

    //             if (!auth()->user()->isSuperAdmin()) {
    //                 $model->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });
    // }
}
