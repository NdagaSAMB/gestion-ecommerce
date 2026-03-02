<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'cost_price',
        'stock',
        'min_stock',
        'sku',
        'image',
        'is_active',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    /**
     * Obtenir l'URL complète de l'image
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset($this->image);
        }
        
        // Image par défaut si aucune image
        return asset('images/default-product.png');
    }
    
    /**
     * Vérifier si l'image est de type SVG
     */
    public function isSvgImage()
    {
        return $this->image && str_ends_with(strtolower($this->image), '.svg');
    }
    
    /**
     * Obtenir le type MIME de l'image
     */
    public function getImageMimeType()
    {
        if (!$this->image) {
            return 'image/png';
        }
        
        $extension = strtolower(pathinfo($this->image, PATHINFO_EXTENSION));
        
        return match($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
            'gif' => 'image/gif',
            default => 'image/jpeg'
        };
    }
    
    /**
     * Obtenir les attributs pour la balise img
     */
    public function getImageAttributes()
    {
        $attributes = [
            'src' => $this->image_url,
            'alt' => $this->name,
            'loading' => 'lazy'
        ];
        
        // Attributs spécifiques pour SVG
        if ($this->isSvgImage()) {
            $attributes['width'] = '100%';
            $attributes['height'] = '100%';
            $attributes['style'] = 'max-width: 100%; max-height: 100%; object-fit: contain;';
        } else {
            $attributes['style'] = '
                max-width: 100%;
                max-height: 100%;
                object-fit: cover;
                transition: transform 0.3s ease;
            ';
            $attributes['onerror'] = '
                this.onerror=null; 
                this.style.display=\'none\'; 
                this.parentElement.querySelector(\'.fallback-image-' . $this->id . '\').style.display=\'block\';
            ';
        }
        
        return $attributes;
    }

        public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isLowStock()
    {
        return $this->stock <= $this->min_stock;
    }
}
