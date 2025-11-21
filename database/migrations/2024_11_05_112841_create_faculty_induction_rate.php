<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacultyInductionRate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faculty_induction_rate', function (Blueprint $table) {
            $table->id();
            $table->string('fi_id')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('project_code')->nullable();
            $table->string('faculty_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('program_id')->nullable();
            $table->string('program')->nullable();
            $table->string('course_offer_no')->nullable();
            $table->string('course')->nullable();
            $table->string('per_hour_rate')->nullable();
            $table->string('conveyance_per_visit')->nullable();
            $table->string('offer_type')->nullable();
            $table->string('financial_year')->nullable();
            $table->string('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('faculty_induction_rate');
    }
}
