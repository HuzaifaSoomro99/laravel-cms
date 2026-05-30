<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'email',
        'phone',
        'address',
        'starting_day',
        'ending_day',
        'on_timing',
        'off_timing',
        'footer_text',
        'facebook',
        'linkedin',
        'twitter',
        'instagram',
    ];
}
