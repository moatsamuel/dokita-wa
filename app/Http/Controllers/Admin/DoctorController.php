<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = User::where('role', 'doctor')
            ->with('doctorprofile.specialty')
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.doctors', compact('doctors'));
    }

    public function show(User $doctor): View
    {
        abort_unless($doctor->role === 'doctor', 404);

        $doctor->load('doctorprofile.specialty');
        $profile = $doctor->doctorprofile;
        $appointments = $profile?->appointments()
            ->with('patientprofile.user')
            ->latest()
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.doctor-details', compact('doctor', 'profile', 'appointments'));
    }

    public function approve(User $doctor): RedirectResponse
    {
        abort_unless($doctor->role === 'doctor', 404);

        $updated = $doctor->doctorprofile()
            ->where('status', 'inactive')
            ->update(['status' => 'active']);

        if ($updated === 0) {
            abort_unless($doctor->doctorprofile()->useWritePdo()->exists(), 404);
        }

        return redirect()->route('admin.doctors.show', $doctor)
            ->with('success', $updated ? 'Doctor approved.' : 'This doctor is already active.');
    }
}
