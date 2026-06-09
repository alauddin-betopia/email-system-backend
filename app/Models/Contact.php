<?php
namespace App\Models;

use Storage;
use Illuminate\Support\Str;
use App\Models\ContactGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'uuid',
        'name',
        'photo',
        'email',
        'phone_number',
        'address',
        'date_of_birth',
        'date_of_joining',
        'employee_code',
        'department_id',
        'designation_id',
        'company_id',
        'branch_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'date_of_birth',
        'date_of_joining',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // STATUS CONSTANTS
    const STATUS_ACTIVE      = 'active';
    const STATUS_INACTIVE    = 'inactive';
    const STATUS_UNSUBSCRIBE = 'unsubscribe';

    const STATUS_LIST = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
        self::STATUS_UNSUBSCRIBE,
    ];

    // ==========================
    // Relationships
    // ==========================
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function deliveredMailActivity()
    {
        return $this->hasMany(DeliveredMail::class);
    }

    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'contact_group_contact');
    }

    // ==========================
    // Accessors
    // ==========================
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo && Storage::disk('public')->exists($this->photo)
            ? asset('storage/' . $this->photo)
            : null;
    }

    // // ==========================
    // // Boot method
    // // ==========================
    // protected static function booted()
    // {
    //     static::addGlobalScope('company', function ($query) {
    //         if (!auth()->user()?->isSuperAdmin()) {
    //             $query->where('company_id', auth()->user()->company_id);
    //         }
    //     });
    // }

    protected static function booted()
    {
        // Global scope: limit to user's company if not super admin
        static::addGlobalScope('company', function ($query) {
            $user = auth()->user();
            if ($user && !$user->isSuperAdmin()) {
                $query->where('company_id', $user->company_id);
                // $query->where('created_by', $user->id);
            }
        });

        // // Creating: UUID, code, created_by, updated_by, company_id
        // static::creating(function ($model) {
        //     $user = Auth::user();

        //     if (!$model->uuid) {
        //         $model->uuid = (string) \Str::uuid();
        //     }

        //     if (!$model->code) {
        //         $model->code = 'CNT-' . strtoupper(rand(100000, 999999));
        //     }

        //     if ($user) {
        //         $model->created_by = $user->id;
        //         $model->updated_by = $user->id;

        //         // Assign company_id if user is NOT super admin
        //         if (!$model->company_id && !$user->isSuperAdmin()) {
        //             $model->company_id = $user->company_id;
        //         }
        //     }
        // });

        // // Updating: updated_by, prevent non-super-admin from changing company_id
        // static::updating(function ($model) {
        //     $user = Auth::user();
        //     if ($user) {
        //         $model->updated_by = $user->id;

        //         if (!$user->isSuperAdmin()) {
        //             $model->company_id = $user->company_id;
        //         }
        //     }
        // });
    }
}
