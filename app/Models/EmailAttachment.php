<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailAttachment extends Model
{
    protected $fillable = [
        'file_name',
        'original_name',
        'file_path',
        'file_ext',
        'file_size',
        'mime_type',
        'email_id',
    ];

    public function email()
    {
        return $this->belongsTo(Email::class);
    }
}
