<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'category',
        'sizes',
        'colors',
        'image',
        'additional_images',
        'stock',
        'is_active'
    ];

    protected $casts = [
        'sizes' => 'array',
        'colors' => 'array',
        'additional_images' => 'array',
        'is_active' => 'boolean'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}