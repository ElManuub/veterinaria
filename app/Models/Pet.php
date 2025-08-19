<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'breed', 'birth_date', 'id_customer', 'tender', 'species', 'description', 'status'
    ];

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function appointmentNote(): HasOne
    {
        return $this->belongsTo(AppointmentNote::class);
    }
}
