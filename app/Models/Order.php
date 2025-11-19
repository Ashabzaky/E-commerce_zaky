<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount',
        'shipping_address',
        'shipping_city', 
        'shipping_postal_code',
        'phone',
        'status',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'tax'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review()
    {
        return $this->hasOne(OrderReview::class);
    }

    public function hasReview()
    {
        return $this->review()->exists();
    }
}