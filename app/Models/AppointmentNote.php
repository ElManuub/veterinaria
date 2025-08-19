<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'data', 'id_appointment', 'id_pet', 'id_customer', 'status'
    ];

    public function appointmet(): HasOne
    {
        return $this->hasOne(Appointmet::class);
    }

    public function pet(): HasOne
    {
        return $this->hasOne(Pet::class);
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

}
