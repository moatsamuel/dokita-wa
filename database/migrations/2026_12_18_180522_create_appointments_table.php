<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_id')->unique();
            $table->string('slug')->unique();
            $table->foreignId('patient_profile_id')->constrained();
            $table->foreignId('doctor_profile_id')->constrained();
            $table->text('visit_reason');
            $table->unsignedInteger('consultation_fee');
            $table->enum('status', [
                'pending',
                'confirmed',
                'in_progress',
                'completed',
                'no_show',
                'cancelled',
                'rejected',
            ])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
