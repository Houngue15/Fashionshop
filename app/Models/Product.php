<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id','name','slug','short_description','description',
        'price','sale_price','sku','stock','main_image',
        'is_active','is_featured','attributes','views',
    ];

    protected function casts(): array {
        return [
            'price'       => 'decimal:0',
            'sale_price'  => 'decimal:0',
            'is_active'   => 'boolean',
            'is_featured' => 'boolean',
            'attributes'  => 'array',
        ];
    }

    protected static function boot() {
        parent::boot();
        static::creating(function ($p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->name).'-'.Str::random(4);
        });
    }

    // ── Relations ────────────────────────────────────────────────────
    public function category()      { return $this->belongsTo(Category::class); }
    public function images()        { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function orderItems()    { return $this->hasMany(OrderItem::class); }

    // ── Accesseurs ───────────────────────────────────────────────────

    // Prix actuel (promo si dispo, sinon normal)
    public function getCurrentPriceAttribute(): float {
        return $this->sale_price ?? $this->price;
    }

    // Est en promo ?
    public function getIsOnSaleAttribute(): bool {
        return !is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    // Pourcentage de réduction
    public function getDiscountPercentAttribute(): int {
        if (!$this->is_on_sale) return 0;
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // Disponible à la vente ?
    public function getIsAvailableAttribute(): bool {
        return $this->is_active && $this->stock > 0;
    }

    // URL de l'image principale
    public function getImageUrlAttribute(): string {
        if ($this->main_image) return asset('storage/'.$this->main_image);
        return asset('images/placeholder.jpg');
    }

    // Prix formaté en FCFA
    public function getFormattedPriceAttribute(): string {
        return number_format($this->current_price, 0, ',', ' ').' FCFA';
    }

    public function getFormattedOriginalPriceAttribute(): string {
        return number_format($this->price, 0, ',', ' ').' FCFA';
    }
}
