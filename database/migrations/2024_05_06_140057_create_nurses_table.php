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
        Schema::create('nurses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade')->after('id');
            $table->string('location')->nullable();
            $table->string('insurance_policy_number')->nullable();
            $table->string('agreement')->nullable();
            $table->string('certificates_from_nursing_schools')->nullable();
            $table->string('professional_certification_document')->nullable();
            $table->string('nursing_license_certification')->nullable();
            $table->string('driving_licence')->nullable();
            $table->string('passport')->nullable();
            $table->string('immunization_records')->nullable();
            $table->string('work_contract_aggrement')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nurses');
    }
};
