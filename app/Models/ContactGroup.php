<?php
namespace App\Models;

use App\Models\Contact;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'status',
        'created_by',
        'updated_by',
        'company_id', // make sure this column exists in your table
    ];

    public function contacts()
    {
        return $this->belongsToMany(
            Contact::class,
            'contact_group_contacts', // pivot table
            'contact_group_id',
            'contact_id'
        );
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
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

    // public function scopeVisibleTo($query)
    // {
    //     if (!is_super_admin()) {
    //         $query->where('created_by', auth()->id());
    //     }
    //     return $query;
    // }

    // protected static function booted()
    // {
    //     // UUID & Code for new groups
    //     static::creating(function ($group) {
    //         $group->uuid = (string) Str::uuid();
    //         $group->code = 'GRP-' . strtoupper(Str::random(6));

    //         if (Auth::check()) {
    //             $group->created_by = Auth::id();
    //             $group->updated_by = Auth::id();

    //             // Assign company_id if not super admin
    //             if (!$group->company_id && !auth()->user()->isSuperAdmin()) {
    //                 $group->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });

    //     // Auto-fill updated_by and prevent company change for non-super-admin
    //     static::updating(function ($group) {
    //         if (Auth::check()) {
    //             $group->updated_by = Auth::id();

    //             if (!auth()->user()->isSuperAdmin()) {
    //                 $group->company_id = auth()->user()->company_id;
    //             }
    //         }
    //     });

    //     // Global scope: only show current user's company data if not super admin
    //     static::addGlobalScope('company', function ($query) {
    //         if (!auth()->user()?->isSuperAdmin()) {
    //             $query->where('company_id', auth()->user()->company_id);
    //         }
    //     });
    // }
}
