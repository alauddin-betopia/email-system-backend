<?php
namespace App\Models;

use Str;
use App\Models\EmailAttachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    protected $fillable = [
        'uuid',
        'code',
        'subject',
        'body',
        'template_id',
        'cc_emails',
        'bcc_emails',
        'from_email',
        'reply_to',
        'company_id',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'cc_emails' => 'array',
        'bcc_emails' => 'array',
    ];

    // Relationships
    public function recipients()
    {
        return $this->hasMany(EmailRecipient::class);
    }

    public function template()
    {
        return $this->belongsTo(EmailTemplate::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attachments()
    {
        return $this->hasMany(EmailAttachment::class);
    }

    public function emailEvents()
    {
        return $this->hasMany(EmailEvent::class, 'email_id');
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

    // Scope: visible to user
    public function scopeVisibleTo($query)
    {
        if (!is_super_admin()) {
            $query->where('created_by', auth()->id());
        }
        return $query;
    }

    // Booted method
    protected static function booted()
    {
        // Global scope: limit to user's company if not super admin
        static::addGlobalScope('company', function ($query) {
            $user = auth()->user();
            if ($user && !$user->isSuperAdmin()) {
                $query->where('company_id', $user->company_id);
            }
        });

        // static::creating(function ($model) {
        //     $user = Auth::user();
        //     if ($user) {
        //         $model->created_by = $user->id;
        //         $model->updated_by = $user->id;

        //         if (!$model->company_id && !$user->isSuperAdmin()) {
        //             $model->company_id = $user->company_id;
        //         }

        //         if (!$model->uuid) {
        //             $model->uuid = (string) \Str::uuid();
        //         }
        //         if (!$model->code) {
        //             $model->code = 'EML-' . strtoupper(\Str::random(6));
        //         }
        //     }
        // });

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
