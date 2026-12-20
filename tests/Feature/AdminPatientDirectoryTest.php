<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPatientDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_saved_profiles_and_paginated_booking_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->createProfile('Patient One');
        $otherPatient = $this->createProfile('Patient Two');
        $unprofiled = User::factory()->create(['role' => 'patient', 'name' => 'Unprofiled Patient']);
        $doctor = DoctorProfile::factory()->create();

        for ($number = 1; $number <= 21; $number++) {
            $this->createBooking($patient, $doctor, sprintf('BOOK-%03d', $number));
        }

        $this->createBooking($otherPatient, $doctor, 'OTHER-PATIENT-BOOKING');

        $this->actingAs($admin)->get(route('admin.patients.index'))
            ->assertOk()
            ->assertSee('Patient One')
            ->assertSee('Patient Two')
            ->assertDontSee($unprofiled->name)
            ->assertSee(route('admin.patients.show', $patient))
            ->assertViewHas('patients', fn ($patients) => $patients->firstWhere('id', $patient->id)->appointments_count === 21);

        $this->get(route('admin.patients.show', $patient))
            ->assertOk()
            ->assertSee('Patient One')
            ->assertSee($patient->user->email)
            ->assertSee('Emergency Contact')
            ->assertSee($doctor->user->name)
            ->assertSee($doctor->specialty->name)
            ->assertSeeInOrder(['BOOK-021', 'BOOK-020'])
            ->assertDontSee('BOOK-001')
            ->assertDontSee('OTHER-PATIENT-BOOKING');

        $this->get(route('admin.patients.show', ['patient' => $patient, 'page' => 2]))
            ->assertOk()
            ->assertSee('BOOK-001')
            ->assertDontSee('BOOK-021')
            ->assertDontSee('OTHER-PATIENT-BOOKING');
    }

    public function test_directory_and_profile_require_an_admin_account(): void
    {
        $patient = $this->createProfile('Restricted Patient');
        $directoryUrl = route('admin.patients.index');
        $detailsUrl = route('admin.patients.show', $patient);

        $this->get($directoryUrl)->assertRedirect(route('login'));
        $this->get($detailsUrl)->assertRedirect(route('login'));

        foreach (['patient', 'doctor'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get($directoryUrl)->assertRedirect(route('dashboard'));
            $this->get($detailsUrl)->assertRedirect(route('dashboard'));
        }
    }

    public function test_admin_sees_empty_states_and_missing_profiles_return_not_found(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.patients.index'))->assertOk()->assertSee('No patient profiles found.');

        $patient = $this->createProfile('Patient Without Bookings');

        $this->get(route('admin.patients.show', $patient))
            ->assertOk()
            ->assertSee('Not provided')
            ->assertSee('No bookings found for this patient.');

        $this->get(route('admin.patients.show', $patient->id + 1))->assertNotFound();
    }

    private function createProfile(string $name): PatientProfile
    {
        $user = User::factory()->create(['role' => 'patient', 'name' => $name]);

        return PatientProfile::forceCreate([
            'user_id' => $user->id,
            'slug' => Str::slug($name),
            'phone' => '+2348034128890',
            'date_of_birth' => '1990-06-16',
            'next_of_kin_name' => 'Emergency Contact',
        ]);
    }

    private function createBooking(PatientProfile $patient, DoctorProfile $doctor, string $reference): void
    {
        Appointment::forceCreate([
            'appointment_id' => $reference,
            'slug' => Str::slug($reference),
            'patient_profile_id' => $patient->id,
            'doctor_profile_id' => $doctor->id,
            'visit_reason' => 'Follow-up consultation',
            'consultation_fee' => 25000,
            'patient_proposed_appointment_date' => '2026-01-10 12:00:00',
            'status' => 'completed',
            'created_at' => '2026-01-01 12:00:00',
        ]);
    }
}
