<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Customer extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'last_name', 
        'phone_number', 
        'google_id',
        'address', 
        'email',  
        'password', 
        'status'
    ];

    public function orders(){
        return $this->belongsTo(Order::class);
    }

    public function appointmentNotes(){
        return $this->belongsTo(AppointmentNote::class);
    }

    public function pets(){
        return $this->belongsTo(Pet::class);
    }
}
