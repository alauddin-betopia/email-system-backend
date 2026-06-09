<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailRecipient extends Model
{
    protected $fillable = [
        'email_id',
        'contact_id',
        'email',
        'status',
        'queued_at',
        'sent_at'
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

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function emailModel()
    {
        return $this->belongsTo(Email::class, 'email_id');
    }

    public function emailEvents()
    {
        return $this->hasMany(
            \App\Models\EmailEvent::class,
            'email_id',     // foreign key on email_email_events
            'email_id'      // local key on email_recipients        
        )->select('id', 'event_type', 'email_id', 'recipient_email');;
    }

    public function logs()
    {
        return $this->hasMany(SendLog::class, 'email_recipient_id');
    }
}
