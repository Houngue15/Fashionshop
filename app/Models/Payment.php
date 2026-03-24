<?php
// app/Models/Payment.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = [
        'order_id','reference','external_reference','network',
        'phone_number','amount','currency','status','api_response','failure_reason',
    ];
    protected function casts(): array {
        return ['amount'=>'decimal:0','api_response'=>'array'];
    }
    public function order() { return $this->belongsTo(Order::class); }
    public function isSuccessful(): bool { return $this->status === 'successful'; }
}
