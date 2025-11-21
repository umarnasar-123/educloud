<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbFopPaperSubjectivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fop_paper_subjectives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');  // 'USER_ID' ko 'user_id' mein convert kiya
            $table->unsignedBigInteger('program_id')->nullable();  // 'PROGRAM_ID' ko 'program_id'
            $table->unsignedBigInteger('faculty_id')->nullable();  // 'FACULTY_ID' ko 'faculty_id'
            $table->unsignedBigInteger('course_id')->nullable();  // 'COURSE_ID' ko 'course_id'
            $table->string('clo', 20)->nullable();  // 'CLO' ko 'clo'
            $table->string('offer_no', 100)->nullable();  // 'OFFER_NO' ko 'offer_no'
            $table->string('offer_type', 100)->nullable();  // 'OFFER_TYPE' ko 'offer_type'
            $table->string('status', 255)->nullable();  // 'STATUS' ko 'status'
            $table->unsignedBigInteger('updated_by')->nullable();  // 'UPDATED_BY' ko 'updated_by'
            $table->string('topic_name', 255)->nullable();  // 'TOPIC_NAME' ko 'topic_name'
            $table->string('book_reference', 255)->nullable();  // 'BOOK_REFERENCE' ko 'book_reference'
            $table->string('total_question', 255)->nullable();  // 'TOTAL_QUESTION' ko 'total_question'
            $table->string('clo_per_question_count', 255)->nullable();  // 'CLO_PER_QUESTION_COUNT' ko 'clo_per_question_count'
            $table->string('clo_per_question_marks', 255)->nullable();  // 'CLO_PER_QUESTION_MARKS' ko 'clo_per_question_marks'
            $table->string('total_marks', 255)->nullable();  // 'TOTAL_MARKS' ko 'total_marks'
            $table->float('number_of_questions')->nullable();  // 'NUMBER_OF_QUESTIONS' ko 'number_of_questions'
            $table->float('paper_time')->nullable();  // 'PAPER_TIME' ko 'paper_time'
            $table->string('per_question_marks', 100)->nullable();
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
        Schema::dropIfExists('qb_fop_paper_subjectives');
    }
}
