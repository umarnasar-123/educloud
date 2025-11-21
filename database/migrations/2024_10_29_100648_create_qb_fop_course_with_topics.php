<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbFopCourseWithTopics extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fop_course_with_topics', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('course_id');
            $table->string('course_code');
            $table->string('topic_name');
            $table->string('offer_type');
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
        Schema::dropIfExists('qb_fop_course_with_topics');
    }
}
