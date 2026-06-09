<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRecipient extends Model
{
    protected $fillable = [
        'campaign_id',
        'contact_id',
        'status',
        'queued_at',
        'sent_at',
        'is_manual',
        'created_by',
        'updated_by',
    ];

    // ---------------------------------------
    // STATUS CONSTANTS
    // ---------------------------------------
    const STATUS_PENDING      = 'pending';
    const STATUS_QUEUED       = 'queued';
    const STATUS_SENT         = 'sent';
    const STATUS_FAILED       = 'failed';
    const STATUS_BOUNCED      = 'bounced';
    const STATUS_UNSUBSCRIBED = 'unsubscribed';

    // List of valid statuses (for validation)
    const STATUS_LIST = [
        self::STATUS_PENDING,
        self::STATUS_QUEUED,
        self::STATUS_SENT,
        self::STATUS_FAILED,
        self::STATUS_BOUNCED,
        self::STATUS_UNSUBSCRIBED,
    ];

    // ---------------------------------------
    // RELATIONSHIPS
    // ---------------------------------------
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function logs()
    {
        return $this->hasMany(SendLog::class, 'campaign_recipient_id');
    }

    public function emailEvents()
    {
        return $this->hasMany(
            \App\Models\CampaignEmailEvent::class,
            'campaign_id',     // foreign key on campaign_email_events
            'campaign_id'      // local key on campaign_recipients        
           )->select('id', 'event_type', 'campaign_id', 'recipient_email'); ;
    }
    
    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    public function scopeVisibleTo($query)
    {
        if (!is_super_admin()) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }
}
