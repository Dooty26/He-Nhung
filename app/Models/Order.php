<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['total_amount'];

    // Relationship: 1 Order có nhiều OrderItem
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
