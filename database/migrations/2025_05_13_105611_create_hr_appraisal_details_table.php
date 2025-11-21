<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hr_appraisal_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ha_id');
            $table->string('type'); // training, target, job_description, future_target
            $table->string('course_details')->nullable();
            $table->string('institute_name')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->string('target_title')->nullable();
            $table->string('target_completion_date')->nullable();
            $table->text('target_impact')->nullable();
            $table->text('target_reason')->nullable();
            $table->text('job_description')->nullable();
            $table->string('future_target_title')->nullable();
            $table->text('future_target_strength')->nullable();
            $table->text('future_commitments')->nullable();
            $table->text('future_job_description')->nullable();
            $table->timestamps();


        });
    }

    public function down()
    {
        Schema::dropIfExists('hr_appraisal_details');
    }
};