<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    /** @use HasFactory<\Database\Factories\SpecialtyFactory> */
    use HasFactory;
    //how one specialty relates with doctorprofile
    public function doctorprofile()
    {
        return $this->hasMany(DoctorProfile::class);
    }
}
