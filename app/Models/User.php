<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // how  one user relates with patientprofile : 1 -1
    function patientprofile(){
        return $this->hasOne(PatientProfile::class);
    }

    // how one user relates with DoctorProfile: 1-1
    function doctorprofile(){
        return $this->hasOne(DoctorProfile::class);
    }


    // return if  a user that has a role of patient and also has a profile set up in patient_profile table:   can book appointment or not
    public function can_book_appointment(){
        return $this->role == "patient"  && 
        $this->patientprofile()->where('status', 'active')->exists();
    }

    // a method that return true if a user is a doctor, has profile doctorprofile and has a status of active
    public function can_doctor()
    {
        return $this->role === 'doctor'
            && $this->doctorprofile()->where('status', 'active')->exists();
    }


    public function initials()
    {
        $names = explode(' ', trim($this->name));

        $initials = '';

        foreach ($names as $name) {
            if (!empty($name)) {
                $initials .= strtoupper(substr($name, 0, 1));
            }
        }

        return $initials;
    }

    

}
