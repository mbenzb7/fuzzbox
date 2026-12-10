<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    protected $fillable = ['figure_id', 'shopee_id', 'name', 'price', 'stock'];

    public function figure()
    {
        return $this->belongsTo(Figure::class);
    }
}