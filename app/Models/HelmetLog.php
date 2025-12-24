<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelmetLog extends Model
{
    protected $fillable = [
        'lock_status',
        'helmet_worn',
        'temperature',
        'humidity',
        'accident_detected',
        'latitude',
        'longitude',
    ];
}
