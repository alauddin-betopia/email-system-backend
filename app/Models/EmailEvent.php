<?php
namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class EmailEvent extends Model
{
    protected $table = 'email_events';

    protected $fillable = [
        'message_id',
        'event_type',
        'recipient_email',
        // 'campaign_id',
        'email_id',
        'payload',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'email_id');
    }
}