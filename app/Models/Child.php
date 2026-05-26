<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'date_of_birth',
        'gender',
        'blood_group',
    ];

    // A child belongs to a parent (user)
    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A child has many bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}