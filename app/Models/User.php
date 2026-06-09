<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     * 
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
        'email_verified_at',
        'phone',
        'photo',
        'is_active',
        'company_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class, 'created_by');
    }

    public function isSuperAdmin(): bool
    {
        // Option 1: Check by role ID
        return $this->roles->contains('id', 1);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }



    protected static function booted()
    {

        // Automatically set created_by, updated_by, company_id
        static::creating(function ($model) {
            $user = Auth::user();
            if ($user) {
                $model->created_by = $user->id;
                $model->updated_by = $user->id;

                // Set company_id for non-super-admins if not already set
                if (!$model->company_id && !$user->isSuperAdmin()) {
                    $model->company_id = $user->company_id;
                }
            }
        });

        static::updating(function ($model) {
            $user = Auth::user();
            if ($user) {
                $model->updated_by = $user->id;

                // Prevent non-super-admins from changing company_id
                if (!$user->isSuperAdmin()) {
                    $model->company_id = $user->company_id;
                }
            }
        });
    }


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    ///

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helper method to get all descendants (users under this admin)
    public function getAllDescendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }

        return $descendants;
    }

    // Helper method to get all descendant IDs
    public function getAllDescendantIds()
    {
        return $this->getAllDescendants()->pluck('id')->toArray();
    }

    // Helper method to check if user has access to another user
    public function hasAccessTo($userId)
    {
        if ($this->super_admin && $this->parent_id === null) {
            // Top-level superadmin has access to everyone
            return true;
        }

        $accessibleIds = array_merge(
            [$this->id],
            $this->getAllDescendantIds()
        );

        return in_array($userId, $accessibleIds);
    }
}
