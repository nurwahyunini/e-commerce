<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'payment_method', // transfer, cod, midtrans, xendit
        'payment_status', // pending, paid, failed, refunded
        'transaction_id', // dari midtrans/xendit
        'paid_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // 1 Payment milik 1 Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
