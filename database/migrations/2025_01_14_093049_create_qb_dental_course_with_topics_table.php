<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbDentalCourseWithTopicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_dental_course_with_topics', function (Blueprint $table) {
            $table->id();
            $table->integer('course_id');
            $table->string('course_code');
            $table->string('topic_name');
            $table->string('offer_type');
            $table->integer('program_id');
            $table->integer('Faculty_id');
            $table->integer('Project_id');
            $table->integer('Dental_Module_year_id');
            $table->integer('status');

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
        Schema::dropIfExists('qb_dental_course_with_topics');
    }
}
