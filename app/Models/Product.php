<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_quantity',
        'stock_status',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'R$ ' . number_format($this->price, 2, ',', '.');
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'available' => 'Disponível',
            'low' => 'Últimas Unidades',
            'out_of_stock' => 'Esgotado',
            default => 'Indefinido',
        };
    }

    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'available' => 'emerald',
            'low' => 'amber',
            'out_of_stock' => 'rose',
            default => 'slate',
        };
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if ($product->stock_quantity <= 0) {
                $product->stock_status = 'out_of_stock';
            } elseif ($product->stock_quantity <= 5) {
                $product->stock_status = 'low';
            } else {
                $product->stock_status = 'available';
            }
        });
    }
}
