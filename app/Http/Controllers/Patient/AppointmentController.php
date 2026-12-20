<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    // a method that returns a form page where patient can book  appointment. It will collect doctor slug through the url: /patient/appointment/{doctorslug}/book. we return the form page along with the details of the doctor
    public function create(Request $request, string $doctorslug): View
    {
        abort_unless($request->user()->can_book_appointment(), 403); // aborting request unless it is from a user eligible to booking..

        $doctor = DoctorProfile::with(["specialty", "user"])->where("slug", $doctorslug)->where("status", "active")->firstOrFail();
       return view("patient.book-appointment", ["doctor"=>$doctor]);

    }

    // a method that stores the appointment details in the appointment table. doctor slug is needed to get the id of the doctor that has the appointment
    public function save(Request $request, string $doctorslug): RedirectResponse
    {
        // details of the user making the request
        $patient = $request->user()->patientprofile()->where('status', 'active')->first();
        abort_unless($patient, 403);

        //details of the doctor booked
        $doctor = DoctorProfile::where('slug', $doctorslug)->where('status', 'active')->firstOrFail();
        $data = $request->validate([
            'date' => ['required', Rule::date()->after(today(Appointment::BOOKING_TIMEZONE)->addDays(7))],
            'visit_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'date.after' => 'Oga, Choose a date and time at least seven days from today.',
        ]);

        $ap = new Appointment;
        $ap->appointment_id  = "APT-".uniqid();
        $ap->slug   = "APT-".uniqid();
        $ap->patient_profile_id  = $patient->id;
        $ap->doctor_profile_id    = $doctor->id;
        $ap->visit_reason   = $data['visit_reason'];
        $ap->consultation_fee    = $doctor->consultation_fee_ngn;
        $ap->patient_proposed_appointment_date = Carbon::parse($data['date'], Appointment::BOOKING_TIMEZONE)->toDateTimeString();
        $ap->save();
        
        return redirect()->route('dashboard')->with('success', 'Appointment request submitted.');
    }
    public function index(Request $request): View
    {
        $patient = $request->user()->patientprofile;
        $appointments = null;

        if ($patient) {
            $appointments = $patient->appointments()
                ->with(['doctorprofile.user', 'doctorprofile.specialty'])
                ->latest()
                ->orderByDesc('id')
                ->paginate(10);
        }

        return view('patient.appointments', compact('appointments'));
    }

}
