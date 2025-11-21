<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbPaperQuestionsFopSubjectivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_paper_questions_fop_subjectives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('qb_fest_paper_detail_id')->nullable();  // 'QB_FEST_PAPER_DETAIL_ID'
            $table->unsignedBigInteger('qb_fest_paper_id')->nullable();  // 'QB_FEST_PAPER_ID'
            $table->unsignedBigInteger('qb_questions_fest_id')->nullable();  // 'QB_QUESTIONS_FEST_ID'
            $table->unsignedBigInteger('program_id')->nullable();  // 'PROGRAM_ID'
            $table->unsignedBigInteger('faculty_id')->nullable();  // 'FACULTY_ID'
            $table->unsignedBigInteger('course_id')->nullable();  // 'COURSE_ID'
            $table->string('topic_name', 255)->nullable();  // 'TOPIC_NAME'
            $table->string('offer_no', 100)->nullable();  // 'OFFER_NO'
            $table->string('book_reference', 255)->nullable();  // 'BOOK_REFERENCE'
            $table->string('difficulty_index', 255)->nullable();  // 'DIFFICULTY_INDEX'
            $table->string('cognitive_level', 255)->nullable();  // 'COGNITIVE_LEVEL'
            $table->string('importance', 255)->nullable();  // 'IMPORTANCE'
            $table->string('clo', 20)->nullable();  // 'CLO'
            $table->string('same_question_marks', 100)->nullable();  // 'SAME_QUESTION_MARKS'
            $table->string('topic_id', 255)->nullable();  // 'TOPIC_ID'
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
        Schema::dropIfExists('qb_paper_questions_fop_subjectives');
    }
}
