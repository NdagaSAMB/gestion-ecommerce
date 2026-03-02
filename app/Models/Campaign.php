<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'discount_percentage',
        'discount_amount',
        'start_date',
        'end_date',
        'is_active',
        'usage_limit',
        'used_count',
        'conditions'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'conditions' => 'array'
    ];
}
