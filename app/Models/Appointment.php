<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // how a single appointment relates with a patientprofile
    public function patientprofile(){
        return $this->belongsTo(PatientProfile::class);
    }

    // how a single appointment relates with a doctorprofile
    public function doctorprofile(){
        return $this->belongsTo(DoctorProfile::class);
    }

}
