<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccinationRequest extends Model
{
    use HasFactory;

    protected $table = 'requests';

    protected $fillable = [
        'user_id',
        'hospital_id',
        'child_id',
        'vaccine_id',
        'status',
        'notes',
    ];

    // A request belongs to a parent (user)
    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A request belongs to a hospital
    public function hospital()
    {
        return $this->belongsTo(User::class, 'hospital_id');
    }

    // A request belongs to a child
    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // A request belongs to a vaccine
    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }
}