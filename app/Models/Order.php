<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending'   => 'รอชำระเงิน',
        'paid'      => 'ชำระเงินแล้ว',
        'shipped'   => 'จัดส่งแล้ว',
        'completed' => 'สำเร็จ',
        'cancelled' => 'ยกเลิก',
    ];

    protected $fillable = ['customer_name', 'customer_phone', 'status', 'total'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeValid($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }
}