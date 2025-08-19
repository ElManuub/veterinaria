<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_name', 'description', 'status', 'sub_category'
    ];

    public function Products(){
        return $this->hasMany(Product::class, 'id_category');
    }
}
