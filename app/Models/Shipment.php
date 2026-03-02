<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'order_id',
        'tracking_number',
        'carrier',
        'status',
        'shipping_cost',
        'shipping_address',
        'shipped_date',
        'delivered_date',
        'notes'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
