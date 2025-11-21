<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbPaperQuestionsFest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_paper_questions_fest', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('qb_fest_paper_detail_id');
            $table->bigInteger('qb_fest_paper_id');
            $table->bigInteger('qb_questions_fest_id');
            $table->bigInteger('program_id')->nullable(); // NUMBER(10,0) for PROGRAM_ID
            $table->bigInteger('faculty_id')->nullable(); // NUMBER(10,0) for FACULTY_ID
            $table->bigInteger('course_id')->nullable(); // NUMBER(10,0) for COURSE_ID
            $table->string('clo', 255)->nullable(); // VARCHAR2(255 BYTE) for TOPIC_NAME
            $table->string('topic_name', 255)->nullable(); // VARCHAR2(255 BYTE) for TOPIC_NAME
            $table->string('offer_no', 255)->nullable(); // VARCHAR2(255 BYTE) for TOPIC_NAME
            $table->string('book_reference', 255)->nullable();; // VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('difficulty_index', 255)->nullable();; // VARCHAR2(255 BYTE) for DIFFICULTY_INDEX
            $table->string('coginitive_level', 255)->nullable();; // VARCHAR2(255 BYTE) for COGNITIVE_LEVEL
            $table->string('importance', 255)->nullable();; // VARCHAR2(255 BYTE) for IMPORTANCE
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
        Schema::dropIfExists('qb_paper_questions_fest');
    }
}
