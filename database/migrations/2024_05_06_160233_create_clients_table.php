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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade')->after('id');
            $table->string('licence_no')->nullable();
            $table->string('client_registration_no')->nullable();
            $table->string('taxation_id')->nullable();
            $table->string('contractual_agreements_no')->nullable();
            $table->string('location')->nullable();
            $table->string('professional_certifications')->nullable();
            $table->string('healthcare_registration_no')->nullable();
            $table->string('facility_certifications_no')->nullable();
            $table->string('radiation_safety_licenses')->nullable();
            $table->string('week_begin_day')->nullable();
            $table->string('week_begin_time')->nullable();
            $table->string('week_end_day')->nullable();
            $table->string('week_end_time')->nullable();
            $table->string('weekend_begin_day')->nullable();
            $table->string('weekend_begin_time')->nullable();
            $table->string('weekend_end_day')->nullable();
            $table->string('weekend_end_time')->nullable();
            $table->string('overtime_pay')->nullable();
            $table->string('overtime_pay_ratio')->nullable();
            $table->string('overtime_bill')->nullable();
            $table->string('overtime_bill_ratio')->nullable();
            $table->string('holiday_pay')->nullable();
            $table->string('holiday_pay_ratio')->nullable();
            $table->string('holiday_bill')->nullable();
            $table->string('holiday_bill_ratio')->nullable();
            $table->string('lunch_time')->nullable();
            $table->string('cancellation_hour')->nullable();
            $table->string('cancellation_rate')->nullable();
            $table->string('holidays')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
