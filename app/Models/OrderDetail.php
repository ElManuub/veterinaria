<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_order', 'id_product', 'unit_price', 'quantity', 'status'
    ];

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function products(){
        return $this->hasMany(Product::class);
    }
}
