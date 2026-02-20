<?php
// database/migrations/2024_01_01_000003_create_applications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 30)->unique();
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();

            // ── Personal Info ──────────────────────────────────────────
            $table->string('family_name', 100);
            $table->string('given_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('name_extension', 10)->nullable();   // Jr. Sr. III
            $table->date('birthdate');
            $table->enum('sex', ['Male', 'Female', 'Prefer not to say']);
            $table->string('barangay', 200);
            $table->string('city_municipality', 100)->default('Dagupan City');
            $table->string('province', 100)->nullable();
            $table->string('email', 200);
            $table->string('cellphone', 20);

            // ── Education ─────────────────────────────────────────────
            $table->text('txt_education');               // human-readable
            $table->string('code_education', 60);        // "Bachelor's Degree"
            $table->decimal('code_education_value', 4, 2)->default(0);   // 0-6
            $table->unsignedSmallInteger('code_education_units')->default(0);
            $table->boolean('code_education_relevant')->default(true);
            $table->string('school_name', 200)->nullable();
            $table->year('graduation_year')->nullable();

            // ── Training ──────────────────────────────────────────────
            $table->text('txt_training')->nullable();
            $table->decimal('code_training_hours', 8, 2)->default(0);
            $table->decimal('code_training_rate', 5, 4)->default(0.0050);

            // ── Experience ────────────────────────────────────────────
            $table->text('txt_experience')->nullable();
            $table->decimal('code_experience_years', 6, 3)->default(0);
            $table->decimal('code_experience_rate', 5, 4)->default(0.0100);
            $table->string('last_position', 200)->nullable();
            $table->string('last_employer', 200)->nullable();

            // ── Eligibility ───────────────────────────────────────────
            $table->string('txt_eligibility', 300)->nullable();
            $table->decimal('code_eligibility_value', 4, 2)->default(0);
            $table->boolean('code_eligibility_relevant')->default(true);
            $table->string('eligibility_rating', 20)->nullable();
            $table->date('eligibility_date')->nullable();

            // ── Computed Scores ───────────────────────────────────────
            $table->decimal('score_education', 7, 4)->default(0);
            $table->decimal('score_training',  7, 4)->default(0);
            $table->decimal('score_experience',7, 4)->default(0);
            $table->decimal('score_eligibility',7, 4)->default(0);
            $table->decimal('score_total',     7, 4)->default(0);
            $table->boolean('met_qs')->default(false);

            // ── Admin ─────────────────────────────────────────────────
            $table->enum('status', [
                'submitted', 'under_review', 'shortlisted', 'rejected', 'hired'
            ])->default('submitted');
            $table->text('admin_remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};