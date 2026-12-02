<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SevaAim extends Model
{
    protected $table = 'seva_aims';

    protected $fillable = ['aim_name', 'review_on', 'proof', 'seen', 'weeks', 'limb', 'review'];

    protected $casts = ['review_on' => 'date', 'seen' => 'boolean'];
}
