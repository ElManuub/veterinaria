<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name', 'description', 'price', 'stock', 'status', 'id_category'
    ];

    public function categorie(){
        return $this->belongsTo(Categorie::class, 'id_category');
    }

    public function order_details(){
        return $this->hasMany(OrderDetail::class);
    }

}
