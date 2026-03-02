<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'company_name',
        'tax_id',
        'type',
        'is_active',
        'credit_limit',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'credit_limit' => 'decimal:2',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    
    public function getTypeLabelAttribute()
    {
        return [
            'individual' => 'Particulier',
            'company' => 'Entreprise',
        ][$this->type] ?? $this->type;
    }
    
    public function getStatusColorAttribute()
    {
        return $this->is_active ? 'success' : 'danger';
    }
    
    public function getStatusLabelAttribute()
    {
        return $this->is_active ? 'Actif' : 'Inactif';
    }
    
    public function getFormattedCreditLimitAttribute()
    {
        return number_format($this->credit_limit, 2, ',', ' ') . ' €';
    }
}