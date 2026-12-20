<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(): View
    {
        $patients = PatientProfile::with('user')
            ->withCount('appointments')
            ->latest()
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.patients', compact('patients'));
    }

    public function show(PatientProfile $patient): View
    {
        $patient->load('user');

        $appointments = $patient->appointments()
            ->with(['doctorprofile.user', 'doctorprofile.specialty'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.patient-details', compact('patient', 'appointments'));
    }
}
