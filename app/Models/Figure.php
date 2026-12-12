<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Figure extends Model
{
    use HasFactory;

    public const LOW_STOCK = 2;

    protected $fillable = ['shopee_id', 'name', 'price', 'stock'];

    public function variations()
    {
        return $this->hasMany(Variation::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}   // 👈 วงเล็บปิด class ต้องอยู่ล่างสุด