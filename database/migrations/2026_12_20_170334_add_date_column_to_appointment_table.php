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
        Schema::table('appointments', function (Blueprint $table) {
            //
            $table->dateTime("patient_proposed_appointment_date")->after("status");
            $table->dateTime("doctor_proposed_appointment_date")->nullable()->after("patient_proposed_appointment_date");
            $table->dateTime("final_appointment_date")->nullable()->after("doctor_proposed_appointment_date");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            //
        });
    }
};
