<?php
// app/Models/Order.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model {
    protected $fillable = [
        'user_id','order_number','status','subtotal','discount_amount',
        'shipping_cost','total','customer_name','customer_email',
        'customer_phone','shipping_address','shipping_city','shipping_country','notes',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function items()      { return $this->hasMany(OrderItem::class); }
    public function payments()   { return $this->hasMany(Payment::class); }

    public static function generateNumber(): string {
        return 'CMD-'.date('Ymd').'-'.strtoupper(Str::random(5));
    }

    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            'pending'    => 'En attente',
            'confirmed'  => 'Confirmé',
            'processing' => 'En préparation',
            'shipped'    => 'Expédié',
            'delivered'  => 'Livré',
            'cancelled'  => 'Annulé',
            default      => $this->status,
        };
    }

    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'pending'    => 'yellow',
            'confirmed'  => 'blue',
            'processing' => 'purple',
            'shipped'    => 'indigo',
            'delivered'  => 'green',
            'cancelled'  => 'red',
            default      => 'gray',
        };
    }
}
