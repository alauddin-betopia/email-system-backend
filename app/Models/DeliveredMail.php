<?php
namespace App\Models;

use App\Models\Email;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class DeliveredMail extends Model
{
    protected $fillable = [
        'code',
        'uuid',
        'contact_id',
        'email_id',
        'campaign_id',
        'company_id',
        'email',
        'status',
        'created_by'
    ];

    const STATUS_UNREAD = 1;
    const STATUS_PENDING = 2;
    const STATUS_READ = 3;
    const STATUS_CLICKED = 4;



    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function emailModel()
    {
        return $this->belongsTo(Email::class, 'email_id');
    }
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeVisibleTo($query)
    {
        if (!is_super_admin()) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }

    protected static function booted()
    {
        // Global scope: limit to user's company if not super admin
        static::addGlobalScope('company', function ($query) {
            if (!auth()->user()?->isSuperAdmin()) {
                $query->where('company_id', auth()->user()->company_id);
            }
        });
    }
}
