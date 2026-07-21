<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number', // buat kode pesanan INV-20250405-001
        'total_amount',
        'status', // pending, paid, processing, shipped, completed, cancelled
        'shipping_address'
    ];

    public function items() // 1 Order punya banyak item
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment() // 1 Order punya 1 Payment
    {
        return $this->hasOne(Payment::class);
    }

    public function user() // 1 Order milik 1 User
    {
        return $this->belongsTo(User::class);
    }

    // opsional: auto generate order number pas create
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_number = 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());
        });
    }
}