<?php

namespace App\Http\Controllers;
use App\Models\DoctorProfile;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // a method that fetches doctor profiles that are active along with their user details: name and their specialty details
    public function index(){
        $doctors = DoctorProfile::where("status", "active")->with(["user", "specialty"])->get();
        return view("doctors", ["doctors"=>$doctors]);
    }

    // a method that collects doctor slug, and fetch a doctor that has that slug. if the doctor is not available, we return 404, if the doctor is blocked we return  404 as well and then if the doctor is available, we return the doctor details along with their content on users table and specialization table
    public function show(DoctorProfile $doctor){
       
       return view("doctor-profile", ["doctor"=>$doctor]);
       
    }

}
