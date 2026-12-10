<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;   // 👈 เพิ่ม
use Illuminate\Database\Eloquent\Model;

class Figure extends Model
{
    use HasFactory;                                       // 👈 เพิ่ม

    protected $fillable = ['shopee_id', 'name', 'price', 'stock'];

    public function variations()
    {
        return $this->hasMany(Variation::class);
    }
}