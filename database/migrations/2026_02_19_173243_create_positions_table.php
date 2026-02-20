<?php
// database/migrations/2024_01_01_000002_create_positions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code_pub')->unique();       // 2301-ACC-005
            $table->string('code_pos');                  // ACC-005
            $table->string('code_office');               // ACC
            $table->string('code_bat');                  // 2301
            $table->year('year');
            $table->unsignedTinyInteger('batch');
            $table->string('position_title');
            $table->string('plantilla_item_no');
            $table->unsignedTinyInteger('salary_grade');
            $table->decimal('monthly_salary', 10, 2);
            $table->text('education_requirement');
            $table->string('training_requirement')->default('None Required');
            $table->string('experience_requirement')->default('None Required');
            $table->string('eligibility_requirement');
            $table->string('place_of_assignment');
            $table->unsignedTinyInteger('vacancies')->default(1);
            $table->date('date_publication');
            $table->date('date_application');
            $table->date('date_expiration');
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};