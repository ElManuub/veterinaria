<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id_customer', 'required_date', 'ship_address', 'ship_state', 'ship_postal_code', 'status'
    ];

    public function orderDetails()
    {
        return $this->belongsTo(OrderDetail::class);
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

}
