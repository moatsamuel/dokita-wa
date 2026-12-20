<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class PatientAppointmentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_newest_booking_appears_after_the_patient_books(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 08:00:00', 'UTC'));
        $patient = $this->createProfile('Booking Patient');
        $otherPatient = $this->createProfile('Other Patient');
        $doctor = DoctorProfile::factory()->create(['status' => 'active']);
        $this->createBooking($patient, $doctor, 'OLDER-BOOKING', '2026-12-29 09:00:00');
        $formUrl = route('patient.appointment.create', ['doctorslug' => $doctor->slug]);
        $bookingUrl = route('patient.appointment.save', ['doctorslug' => $doctor->slug]);

        $this->actingAs($patient->user)->get($formUrl)
            ->assertOk()
            ->assertSee('West Africa Time');

        $this->post($bookingUrl, [
            'date' => '2027-01-05T10:30',
            'visit_reason' => 'Follow up on a recent consultation.',
        ])->assertRedirect(route('dashboard'));

        $appointment = $patient->appointments()->orderByDesc('id')->firstOrFail();
        $this->createBooking($otherPatient, $doctor, 'OTHER-BOOKING', '2027-01-04 09:00:00');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'patient_profile_id' => $patient->id,
            'doctor_profile_id' => $doctor->id,
            'status' => 'pending',
            'patient_proposed_appointment_date' => '2027-01-05 10:30:00',
        ]);

        $this->get(route('dashboard'))->assertOk()
            ->assertViewHas('nextAppointment', fn (Appointment $next) => $next->is($appointment))
            ->assertSee('Appointment request submitted.')
            ->assertSee($appointment->appointment_id)
            ->assertSee($doctor->user->name)
            ->assertSee($doctor->specialty->name)
            ->assertSee('Proposed time')
            ->assertSee('10:30 am WAT')
            ->assertDontSee('OLDER-BOOKING')
            ->assertDontSee('OTHER-BOOKING');
    }

    public function test_the_card_skips_past_and_cancelled_bookings_and_uses_the_final_time(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 08:00:00', 'UTC'));
        $patient = $this->createProfile('Returning Patient');
        $doctor = DoctorProfile::factory()->create();
        $this->createBooking($patient, $doctor, 'PAST-BOOKING', '2026-12-20 08:30:00');
        $this->createBooking($patient, $doctor, 'CANCELLED-BOOKING', '2027-01-03 09:30:00', ['status' => 'cancelled']);
        $this->createBooking($patient, $doctor, 'PAST-FINAL-TIME', '2027-01-04 09:30:00', [
            'status' => 'confirmed',
            'doctor_proposed_appointment_date' => '2027-01-05 09:30:00',
            'final_appointment_date' => '2026-12-19 09:30:00',
        ]);

        $this->actingAs($patient->user)->get(route('dashboard'))->assertOk()
            ->assertSee('No upcoming appointments.');

        $this->createBooking($patient, $doctor, 'DOCTOR-PROPOSED-BOOKING', '2026-12-19 09:30:00', [
            'doctor_proposed_appointment_date' => '2027-01-04 11:45:00',
        ]);

        $this->get(route('dashboard'))->assertOk()
            ->assertSee('DOCTOR-PROPOSED-BOOKING')
            ->assertSee('11:45 am WAT');

        $this->createBooking($patient, $doctor, 'CONFIRMED-BOOKING', '2027-01-04 09:30:00', [
            'status' => 'confirmed',
            'final_appointment_date' => '2027-01-04 14:15:00',
        ]);

        $this->get(route('dashboard'))->assertOk()
            ->assertSee('CONFIRMED-BOOKING')
            ->assertSee('Appointment time')
            ->assertSee('2:15 pm WAT')
            ->assertDontSee('9:30 am WAT');
    }

    public function test_patient_needs_an_active_profile_to_book(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = DoctorProfile::factory()->create(['status' => 'active']);
        $params = ['doctorslug' => $doctor->slug];

        $this->actingAs($patient);
        $this->get(route('dashboard'))->assertOk()->assertSee('Update Profile Here');
        $this->get(route('patient.appointment.create', $params))->assertForbidden();
        $this->post(route('patient.appointment.save', $params))->assertForbidden();
        $this->assertDatabaseCount('appointments', 0);
    }

    private function createProfile(string $name): PatientProfile
    {
        $user = User::factory()->create(['role' => 'patient', 'name' => $name]);

        return PatientProfile::forceCreate([
            'user_id' => $user->id,
            'slug' => Str::slug($name),
            'phone' => '+2348034128890',
            'date_of_birth' => '1990-06-16',
        ]);
    }

    private function createBooking(PatientProfile $patient, DoctorProfile $doctor, string $reference, string $date, array $details = []): void
    {
        Appointment::forceCreate([
            'appointment_id' => $reference,
            'slug' => Str::slug($reference),
            'patient_profile_id' => $patient->id,
            'doctor_profile_id' => $doctor->id,
            'visit_reason' => 'Follow-up consultation.',
            'consultation_fee' => 25000,
            'patient_proposed_appointment_date' => $date,
            ...$details,
        ]);
    }
}
