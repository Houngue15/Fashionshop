<?php
// app/Models/ProductImage.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model {
    protected $fillable = ['product_id','image','is_main','sort_order'];
    public function product() { return $this->belongsTo(Product::class); }
    public function getUrlAttribute(): string { return asset('storage/'.$this->image); }
}
