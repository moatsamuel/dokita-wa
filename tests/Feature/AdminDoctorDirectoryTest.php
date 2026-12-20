<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDoctorDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_doctors_and_their_own_booking_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $doctor = User::factory()->create(['role' => 'doctor', 'name' => 'Doctor With Profile']);
        $profile = DoctorProfile::factory()->for($doctor)->create(['bio' => 'Professional profile for review.']);
        $otherProfile = DoctorProfile::factory()->create();
        $unprofiled = User::factory()->create(['role' => 'doctor', 'name' => 'Doctor Without Profile']);
        $patientUser = User::factory()->create(['role' => 'patient', 'name' => 'Booking Patient']);
        $patient = PatientProfile::forceCreate([
            'user_id' => $patientUser->id,
            'slug' => 'booking-patient',
            'phone' => '+2348034128890',
            'date_of_birth' => '1990-06-16',
        ]);

        $this->createBooking($profile, $patient, 'BOOK-001');
        $this->createBooking($otherProfile, $patient, 'OTHER-DOCTOR-BOOKING');

        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee($doctor->name)
            ->assertSee($unprofiled->name)
            ->assertSee('Awaiting approval')
            ->assertSee('Profile not submitted')
            ->assertDontSee($patientUser->name);

        $this->get(route('admin.doctors.show', $doctor))
            ->assertOk()
            ->assertSee($profile->mdcn_license_number)
            ->assertSee($profile->specialty->name)
            ->assertSee($profile->bio)
            ->assertSee($patientUser->name)
            ->assertSee('BOOK-001')
            ->assertDontSee('OTHER-DOCTOR-BOOKING')
            ->assertSee('Approve doctor');

        $this->get(route('admin.doctors.show', $unprofiled))
            ->assertOk()
            ->assertSee('Profile not submitted')
            ->assertDontSee('Approve doctor');

        $this->get(route('admin.doctors.show', $patientUser))->assertNotFound();
    }

    public function test_admin_can_approve_a_submitted_profile_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $profile = DoctorProfile::factory()->create();
        $doctor = $profile->user;
        $detailsUrl = route('admin.doctors.show', $doctor);
        $approvalUrl = route('admin.doctors.approve', $doctor);

        $this->assertFalse($doctor->can_doctor());

        $this->actingAs($admin)->patch($approvalUrl)
            ->assertRedirect($detailsUrl)
            ->assertSessionHas('success', 'Doctor approved.');

        $approvedAt = $profile->refresh()->updated_at;
        $this->assertSame('active', $profile->status);
        $this->assertTrue($doctor->can_doctor());
        $this->get($detailsUrl)->assertOk()->assertSee('Doctor approved.')->assertDontSee('Approve doctor');

        $this->travel(1)->minute();

        $this->patch($approvalUrl)->assertRedirect($detailsUrl)
            ->assertSessionHas('success', 'This doctor is already active.');
        $this->assertEquals($approvedAt, $profile->refresh()->updated_at);
    }

    public function test_directory_shows_pagination_links_when_there_are_more_than_ten_doctors(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $oldestDoctor = User::factory()->create(['role' => 'doctor', 'name' => 'Oldest Doctor']);
        User::factory(9)->create(['role' => 'doctor']);
        $directoryUrl = route('admin.doctors.index');
        $secondPageUrl = route('admin.doctors.index', ['page' => 2]);

        $this->get($directoryUrl)->assertOk()->assertDontSee('Doctor directory pages');

        $newestDoctor = User::factory()->create(['role' => 'doctor', 'name' => 'Newest Doctor']);

        $this->get($directoryUrl)
            ->assertOk()
            ->assertSee('Doctor directory pages')
            ->assertSee('Showing 1–10 of 11 doctors')
            ->assertSee('href="'.$secondPageUrl.'" rel="next"', false)
            ->assertSee($newestDoctor->name)
            ->assertDontSee($oldestDoctor->name);

        $this->get($secondPageUrl)
            ->assertOk()
            ->assertSee('Showing 11 of 11 doctors')
            ->assertSee('rel="prev"', false)
            ->assertSee($oldestDoctor->name)
            ->assertDontSee($newestDoctor->name);
    }

    public function test_doctor_can_only_be_approved_by_an_admin_after_submitting_a_profile(): void
    {
        $profile = DoctorProfile::factory()->create();
        $doctor = $profile->user;
        $directoryUrl = route('admin.doctors.index');
        $detailsUrl = route('admin.doctors.show', $doctor);
        $approvalUrl = route('admin.doctors.approve', $doctor);

        $this->get($directoryUrl)->assertRedirect(route('login'));
        $this->get($detailsUrl)->assertRedirect(route('login'));
        $this->patch($approvalUrl)->assertRedirect(route('login'));

        $this->actingAs($doctor);
        $this->get($directoryUrl)->assertRedirect(route('dashboard'));
        $this->get($detailsUrl)->assertRedirect(route('dashboard'));
        $this->patch($approvalUrl)->assertRedirect(route('dashboard'));
        $this->assertSame('inactive', $profile->refresh()->status);

        $admin = User::factory()->create(['role' => 'admin']);
        $unprofiled = User::factory()->create(['role' => 'doctor']);

        $this->actingAs($admin);
        $this->patch(route('admin.doctors.approve', $unprofiled))->assertNotFound();
        $this->patch(route('admin.doctors.approve', $admin))->assertNotFound();
        $this->assertDatabaseCount('doctor_profiles', 1);
    }

    private function createBooking(DoctorProfile $doctor, PatientProfile $patient, string $reference): void
    {
        Appointment::forceCreate([
            'appointment_id' => $reference,
            'slug' => strtolower($reference),
            'doctor_profile_id' => $doctor->id,
            'patient_profile_id' => $patient->id,
            'visit_reason' => 'Follow-up consultation',
            'consultation_fee' => 25000,
            'patient_proposed_appointment_date' => '2026-01-10 12:00:00',
            'status' => 'completed',
        ]);
    }
}
