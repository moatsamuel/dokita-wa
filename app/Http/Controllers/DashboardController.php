<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        return match ($user->role) {
            'patient' => $this->patientDashboard($user),
            'doctor' => view('doctor.dashboard'),
            'admin' => view('admin.dashboard'),
            default => redirect('/'),
        };
    }

    private function patientDashboard(User $user): View
    {
        $patient = $user->patientprofile()
            ->where('status', 'active')
            ->first();

        $canBookAppointment = false;
        $nextAppointment = null;
        $appointmentTime = null;

        if ($patient) {
            $canBookAppointment = true;
            $now = now(Appointment::BOOKING_TIMEZONE)->toDateTimeString();

            $nextAppointment = $patient->appointments()
                ->with(['doctorprofile.user', 'doctorprofile.specialty'])
                ->whereIn('status', ['pending', 'confirmed'])
                ->where(function ($query) use ($now) {
                    // Fall back to a proposed date only when the preferred date is missing.
                    $query->where('final_appointment_date', '>=', $now)
                        ->orWhere(function ($query) use ($now) {
                            $query->whereNull('final_appointment_date')
                                ->where('doctor_proposed_appointment_date', '>=', $now);
                        })
                        ->orWhere(function ($query) use ($now) {
                            $query->whereNull('final_appointment_date')
                                ->whereNull('doctor_proposed_appointment_date')
                                ->where('patient_proposed_appointment_date', '>=', $now);
                        });
                })
                ->latest()
                ->orderByDesc('id')
                ->first();

            if ($nextAppointment) {
                if ($nextAppointment->final_appointment_date) {
                    $date = $nextAppointment->final_appointment_date;
                } elseif ($nextAppointment->doctor_proposed_appointment_date) {
                    $date = $nextAppointment->doctor_proposed_appointment_date;
                } else {
                    $date = $nextAppointment->patient_proposed_appointment_date;
                }

                $appointmentTime = Carbon::parse($date, Appointment::BOOKING_TIMEZONE);
            }
        }

        return view('patient.dashboard', compact(
            'canBookAppointment',
            'nextAppointment',
            'appointmentTime',
        ));
    }
}
