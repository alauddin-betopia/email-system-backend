<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CampaignAttachment extends Model
{
    protected $fillable = ['file_name', 'campaign_id', 'original_name', 'file_path', 'file_ext', 'file_size', 'mime_type'];

    public function getUrlAttribute()
    {
        return Storage::url($this->file_name);
    }

    // public function getUrlAttribute()
    // {
    //     return $this->file_path
    //         ? Storage::disk('public')->url($this->file_path)
    //         : null;
    // }
}
