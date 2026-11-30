<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
    protected $table = 'appointments';

    protected $fillable = ['pet_id', 'service_id', 'appointment_date', 'status', 'notes'];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }
}