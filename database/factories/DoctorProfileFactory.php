<?php

namespace Database\Factories;

use App\Models\DoctorProfile;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DoctorProfile>
 */
class DoctorProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'doctor']),
            'specialty_id' => fn () => Specialty::where('status', 'active')->inRandomOrder()->value('id')
                ?? Specialty::firstOrCreate(
                    ['slug' => 'general-medicine'],
                    ['name' => 'General Medicine', 'description' => SpecialtyFactory::SPECIALTIES['General Medicine']],
                )->id,
            'slug' => 'doctor-'.Str::uuid(),
            'phone' => fake()->numerify('+2348#########'),
            'mdcn_license_number' => 'MDCN/TEST/'.Str::ulid(),
            'years_experience' => fake()->numberBetween(1, 40),
            'consultation_fee_ngn' => fake()->numberBetween(5, 50) * 1000,
            'bio' => fake()->sentences(2, true),
            'status' => 'inactive',
        ];
    }
}
