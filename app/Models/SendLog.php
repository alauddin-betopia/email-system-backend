<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SendLog extends Model
{
    protected $fillable = [
        'campaign_recipient_id',
        'email_recipient_id',
        'result',
        'raw_response',
        'occurred_at',
    ];



    // ---------------------------------------
    // RESULT CONSTANTS
    // ---------------------------------------
    const RESULT_DELIVERED = 'delivered';
    const RESULT_BOUNCED   = 'bounced';
    const RESULT_REJECTED  = 'rejected';

    const RESULTS = [
        self::RESULT_DELIVERED,
        self::RESULT_BOUNCED,
        self::RESULT_REJECTED,
    ];

    // ---------------------------------------
    // CASTS
    // ---------------------------------------
    protected $casts = [
        'raw_response' => 'array',
        'occurred_at'  => 'datetime',
    ];

    // ---------------------------------------
    // RELATIONSHIPS
    // ---------------------------------------
    public function recipient()
    {
        return $this->belongsTo(CampaignRecipient::class, 'campaign_recipient_id');
    }
}
