<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Campaign extends Model
{
    protected $fillable = [
        'uuid',
        'code',
        'name',
        'subject',
        'email_template_id',
        'status',
        'cc_emails',
        'company_id',
        'created_by',
        'updated_by',
    ];

    // ---------------------------------------
    // STATUS CONSTANTS
    // ---------------------------------------
    const STATUS_DRAFT     = 'draft';
    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_RUNNING   = 'running';
    const STATUS_PAUSED    = 'paused';
    const STATUS_COMPLETED = 'completed';

    const STATUS_LIST = [
        self::STATUS_DRAFT,
        self::STATUS_SCHEDULED,
        self::STATUS_RUNNING,
        self::STATUS_PAUSED,
        self::STATUS_COMPLETED,
    ];

    // ---------------------------------------
    // CASTS
    // ---------------------------------------
    protected $casts = [
        'cc_emails' => 'array',
    ];

    // ---------------------------------------
    // RELATIONSHIPS
    // ---------------------------------------
    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'email_template_id');
    }

    public function recipients()
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function attachments()
    {
        return $this->hasMany(CampaignAttachment::class);
    }

    public function schedule()
    {
        return $this->hasOne(CampaignSchedule::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function emailEvents()
    {
        return $this->hasMany(CampaignEmailEvent::class, 'campaign_id');
    }

    public function groups()
    {
        return $this->belongsToMany(
            ContactGroup::class,
            'campaign_groups',
            'campaign_id',
            'contact_group_id'
        );
    }

    // protected static function booted()
    // {
    //     static::addGlobalScope('company', function ($query) {
    //         if (!auth()->user()?->isSuperAdmin()) {
    //             $query->where('company_id', auth()->user()->company_id);
    //         }
    //     });
    // }

    // ---------------------------------------
    // SCOPES
    // ---------------------------------------
    public function scopeVisibleTo($query)
    {
        if (Auth::check() && !is_super_admin()) {
            $query->where('created_by', Auth::id());
        }

        return $query;
    }


    protected static function booted()
    {
        static::addGlobalScope('creator', function (Builder $query) {
            $user = Auth::user();

            if ($user && !$user->isSuperAdmin()) {
                $query->where('created_by', $user->id);
            }
        });

        // static::creating(function ($model) {
        //     $user = Auth::user();
        //     if (!$user) return;

        //     $model->created_by = $user->id;
        //     $model->updated_by = $user->id;

        //     if (empty($model->uuid)) {
        //         $model->uuid = (string) Str::uuid();
        //     }

        //     if (empty($model->code)) {
        //         $model->code = 'CMP-' . strtoupper(Str::random(6));
        //     }
        // });

        // static::updating(function ($model) {
        //     $user = Auth::user();
        //     if (!$user) return;

        //     $model->updated_by = $user->id;
        // });
    }
    // ---------------------------------------
    // BOOTED (SAFE)
    // ---------------------------------------
    // protected static function booted()
    // {
    //     /**
    //      * ✅ GLOBAL COMPANY SCOPE (SAFE)
    //      */
    //     static::addGlobalScope('company', function ($query) {
    //         $user = Auth::user();

    //         if ($user && !$user->isSuperAdmin()) {
    //             $query->where('campaigns.company_id', $user->company_id);
    //             $query->where('campaigns.created_by', $user->id);
    //         }
    //     });

    //     /**
    //      * ✅ CREATING
    //      */
    //     static::creating(function ($model) {
    //         $user = Auth::user();

    //         if (!$user) {
    //             return;
    //         }

    //         $model->created_by = $user->id;
    //         $model->updated_by = $user->id;

    //         if (!$user->isSuperAdmin() && empty($model->company_id)) {
    //             $model->company_id = $user->company_id;
    //         }

    //         if (empty($model->uuid)) {
    //             $model->uuid = (string) Str::uuid();
    //         }

    //         if (empty($model->code)) {
    //             $model->code = 'CMP-' . strtoupper(Str::random(6));
    //         }
    //     });

    //     /**
    //      * ✅ UPDATING
    //      */
    //     static::updating(function ($model) {
    //         $user = Auth::user();

    //         if (!$user) {
    //             return;
    //         }

    //         $model->updated_by = $user->id;

    //         if (!$user->isSuperAdmin()) {
    //             $model->company_id = $user->company_id;
    //         }
    //     });
    // }
}
