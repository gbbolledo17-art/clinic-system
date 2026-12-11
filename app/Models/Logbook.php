<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'student_id_access', 'program_work_status', 
        'year', 'address', 'sex', 'reason_of_visit', 'visit_datetime'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}