<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    /** @use HasFactory<\Database\Factories\PatientProfileFactory> */
    use HasFactory;
    // how a patientProfile relates with a user: 1-1
    function user(){
        $this->belongsTo(User::class);
    }

    // how a patientprofile relates with appointments
    function appointments(){
        return $this->hasMany(Appointment::class);
    }

    

}
