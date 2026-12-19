<?php

namespace App\Http\Controllers\Patient;
use App\Models\PatientProfile; // patientprofile model will be used to insert|fetch|update|delete  from patient_profiles table

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // gives us access to different methods that can be used to manipulate strings

class PatientProfileController extends Controller
{

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        //
        return view("patient.profile");
    }

    // store or update a patient profile
    public function store(Request $request){
        // validate +2348060913903
        $request->validate([
            "phone" => "required|min:14|max:14|starts_with:+234",
            "date_of_birth"=> "required",
            "blood_group"  => "nullable",
            "genotype"     => "nullable"
        ]);
   
        $user_id = auth()->user()->id; // id of the person currently logged in
        $current_user_id = auth()->user()->name. " " . uniqid(); // getting name of current logged user and attaching a unique id to it
        $slug = Str::slug($current_user_id, "-"); // generating slug for the user creating profile
        // match it to db columns
        $pp = new PatientProfile;
        $pp->user_id = $user_id;
        $pp->phone = $request->phone;
        $pp->slug = $slug;
        $pp->date_of_birth = $request->date_of_birth;
        $pp->blood_group =  $request->blood_group;
        $pp->genotype  = $request->genotype;
        // save method
        $result = $pp->save();
        return redirect()->route("dashboard")->with("success", "Profile set up successfully");

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
