<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSummary extends Model
{
    protected $table = 'email_summaries';

    protected $fillable = [
        'email_id',
        'summary',
        'original_body',
        'created_by',
    ];

    public function email()
    {
        return $this->belongsTo(Email::class, 'email_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
