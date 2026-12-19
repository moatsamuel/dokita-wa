<?php

namespace Database\Seeders;

use App\Models\DoctorProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SpecialtySeeder::class);

        $users = User::factory(30)
            ->sequence(['role' => 'patient'], ['role' => 'doctor'], ['role' => 'admin'])
            ->create();

        foreach ($users->where('role', 'doctor') as $doctor) {
            DoctorProfile::factory()->for($doctor)->create();
        }

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
