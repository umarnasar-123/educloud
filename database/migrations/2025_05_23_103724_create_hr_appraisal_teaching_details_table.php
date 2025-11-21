<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAppraisalTeachingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_appraisal_teaching_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ha_id');
            $table->string('appraisal_type');
            $table->string('type'); // training, target, job_description
            $table->string('course_details')->nullable();
            $table->string('institute_name')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->string('target_title')->nullable();
            $table->string('target_domain')->nullable();
            $table->string('target_weightage')->nullable();
            $table->date('target_completion')->nullable();
            $table->string('target_reason')->nullable();
            $table->string('targets_job_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hr_appraisal_teaching_details');
    }
}
