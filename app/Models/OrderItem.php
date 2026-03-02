<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price', // Utiliser 'price' au lieu de 'unit_price'
        'total', // Utiliser 'total' au lieu de 'subtotal'
        'total_price', // Ajouter total_price
    ];
    
    protected $casts = [
        'price' => 'decimal:2', // Utiliser 'price' au lieu de 'unit_price'
        'total' => 'decimal:2', // Utiliser 'total' au lieu de 'subtotal'
        'total_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Ajouter des accesseurs pour la compatibilité
    public function getUnitPriceAttribute()
    {
        return $this->price;
    }
    
    public function getSubtotalAttribute()
    {
        return $this->total;
    }
}