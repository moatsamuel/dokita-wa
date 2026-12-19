<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorProfile;
use App\Models\Specialty;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DoctorProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $doctor = $request->user();
        $profilePage = redirect()->route('doctor.profile.show');

        if ($doctor->doctorprofile()->exists()) {
            return $profilePage;
        }

        $details = $request->validate([
            'phone' => ['required', 'string', 'min:14', 'max:14',  'starts_with:+234' ],
            'specialty_id' => ['required', 'integer', Rule::exists('specialties', 'id')->where('status', 'active')],
            'mdcn_license_number' => ['required', 'string', 'max:255', Rule::unique('doctor_profiles')],
            'years_experience' => ['required', 'integer', 'min:0', 'max:100'],
            'consultation_fee_ngn' => ['required', 'integer', 'min:0', 'max:10000000'],
            'bio' => ['required', 'string', 'max:1000'],
        ]);

        $profile = new DoctorProfile;
        $profile->slug = Str::limit(Str::slug($doctor->name), 200, '').'-'.Str::uuid();
        $profile->phone = $details['phone'];
        $profile->specialty_id = $details['specialty_id'];
        $profile->mdcn_license_number = $details['mdcn_license_number'];
        $profile->years_experience = $details['years_experience'];
        $profile->consultation_fee_ngn = $details['consultation_fee_ngn'];
        $profile->bio = $details['bio'];

         $doctor->doctorprofile()->save($profile);

        return $profilePage->with('success', 'Profile set up successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request): View
    {
        $doctor = $request->user();
        $profile = $doctor->doctorprofile()->with('specialty')->first();
        $specialties = $profile ? collect() : Specialty::where('status', 'active')->orderBy('name')->get(['id', 'name']);

        return view('doctor.profile', compact('doctor', 'profile', 'specialties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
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
