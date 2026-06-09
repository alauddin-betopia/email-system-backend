<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'uuid',
        'code',
        'company_name',
        'company_address',
        'company_logo',
        'company_website',
        'company_email',
        'company_phone',
        'description',
    ];

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function designations()
    {
        return $this->hasMany(Designation::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('company', function ($query) {
            if (!auth()->user()?->isSuperAdmin()) {
                $query->where('id', auth()->user()->company_id);
            }
        });
    }
    
}
