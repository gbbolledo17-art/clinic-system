<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'unique_id', 'first_name', 'middle_name', 'last_name',
        'birthdate', 'gender', 'sex', 'contact_number', 'email', 'address',
        'course', 'program', 'year_level', 'year', 'department', 'position', 'work_status',
    ];

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class)->latest('visit_date');
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class)->latest('visit_datetime');
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }
}