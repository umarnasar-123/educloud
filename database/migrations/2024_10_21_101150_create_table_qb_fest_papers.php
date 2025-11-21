<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableQbFestPapers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fest_paper', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id'); // NUMBER(10,0) for USER_ID
            $table->bigInteger('program_id')->nullable(); // NUMBER(10,0) for PROGRAM_ID
            $table->bigInteger('faculty_id')->nullable(); // NUMBER(10,0) for FACULTY_ID
            $table->bigInteger('course_id')->nullable(); // NUMBER(10,0) for COURSE_ID
            $table->string('clo', 20)->nullable(); // VARCHAR2(20 BYTE) for Q_CLO_COLUMN
            $table->string('offer_no', 100)->nullable(); // VARCHAR2(100 BYTE) for OFFER_NO
            $table->string('offer_type', 100)->nullable(); // VARCHAR2(100 BYTE) for OFFER_NO
            $table->string('status')->default(true); // VARCHAR2(100 BYTE) for OFFER_NO
            $table->bigInteger('updated_by')->nullable(); // NUMBER(19,0) for UPDATED_BY
            $table->string('topic_name', 255)->nullable(); // VARCHAR2(255 BYTE) for TOPIC_NAME
            $table->string('book_reference', 255)->nullable();// VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('total_question', 255)->nullable();// VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('clo_per_question_count', 255)->nullable();// VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('clo_per_question_marks', 255)->nullable();// VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('total_marks', 255)->nullable();// VARCHAR2(255 BYTE) for BOOK_REFERENCE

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
        Schema::dropIfExists('qb_fest_paper');
    }
}
