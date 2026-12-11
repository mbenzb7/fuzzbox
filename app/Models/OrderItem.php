<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['figure_id', 'name', 'price', 'quantity'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function figure()
    {
        return $this->belongsTo(Figure::class);
    }

    public function subtotal(): int
    {
        return $this->price * $this->quantity;
    }
}