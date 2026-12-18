<?php

namespace Database\Seeders;

use App\Models\Specialty;
use Database\Factories\SpecialtyFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SpecialtySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SpecialtyFactory::SPECIALTIES as $name => $description) {
            Specialty::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description],
            );
        }
    }
}
