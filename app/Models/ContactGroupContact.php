<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class ContactGroupContact extends Model
{


    // protected static function booted()
    // {
    //     static::creating(function ($group) {
    //         $group->uuid = (string) Str::uuid();
    //         $group->code = 'GCON-' . strtoupper(Str::random(6));
    //     });
    // }
}
