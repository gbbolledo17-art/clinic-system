<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'visit_date', 'complaint', 'diagnosis', 'treatment',
        'blood_pressure', 'temperature', 'pulse_rate', 'respiratory_rate',
        'height', 'weight', 'notes', 'attending_staff',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}