<?php

namespace Database\Factories;

use App\Models\Specialty;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Specialty>
 */
class SpecialtyFactory extends Factory
{
    public const SPECIALTIES = [
        'Cardiology' => 'Care for heart and blood vessel conditions.',
        'Pediatrics' => 'Health care for infants, children, and adolescents.',
        'Orthopedics' => 'Care for bones, joints, muscles, and related injuries.',
        'Dermatology' => 'Care for skin, hair, and nail conditions.',
        'General Medicine' => 'Routine checkups and care for common illnesses.',
        'Obstetrics & Gynecology' => 'Pregnancy care and care for reproductive health.',
        'Neurology' => 'Care for conditions affecting the brain, spinal cord, and nerves.',
        'Ophthalmology' => 'Medical and surgical care for the eyes and vision.',
        'Gastroenterology' => 'Care for conditions affecting the digestive system.',
        'Psychiatry' => 'Diagnosis and treatment of mental health conditions.',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(array_keys(self::SPECIALTIES));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => self::SPECIALTIES[$name],
        ];
    }
}
