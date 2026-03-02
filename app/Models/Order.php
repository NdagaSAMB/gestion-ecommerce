<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'customer_id',
        'user_id',
        'status',
        'notes',
        'total', // Utiliser 'total' au lieu de 'total_amount'
        'tax_amount', // Ajouter tax_amount
    ];
    
    protected $casts = [
        'total' => 'decimal:2', // Utiliser 'total' au lieu de 'total_amount'
        'tax_amount' => 'decimal:2',
        'created_at' => 'datetime', // Utiliser created_at au lieu de order_date
        'updated_at' => 'datetime',
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ][$this->status] ?? 'secondary';
    }
    
    public function getStatusLabelAttribute()
    {
        return [
            'pending' => 'En attente',
            'processing' => 'En traitement',
            'shipped' => 'Expédiée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée',
        ][$this->status] ?? $this->status;
    }
    
    // Ajouter un attribut pour le numéro de commande (utiliser l'ID)
    public function getOrderNumberAttribute()
    {
        return 'ORD-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}