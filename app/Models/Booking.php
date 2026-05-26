<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'child_id',
        'vaccine_id',
        'hospital_id',
        'booking_date',
        'status',
    ];

    // A booking belongs to a parent (user)
    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A booking belongs to a child
    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // A booking belongs to a vaccine
    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }

    // A booking belongs to a hospital
    public function hospital()
    {
        return $this->belongsTo(User::class, 'hospital_id');
    }
}