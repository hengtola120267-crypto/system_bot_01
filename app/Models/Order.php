<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_name', 'phone', 'location_address', 'map_coordinates', 'payment_method', 'total_cups', 'total_price', 'items', 'status'];
    protected $casts = ['items' => 'array'];
}
