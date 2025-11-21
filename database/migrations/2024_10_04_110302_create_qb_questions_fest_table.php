<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbQuestionsFestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_questions_fest', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id'); // NUMBER(10,0) for USER_ID
            $table->bigInteger('program_id')->nullable(); // NUMBER(10,0) for PROGRAM_ID
            $table->bigInteger('faculty_id')->nullable(); // NUMBER(10,0) for FACULTY_ID
            $table->bigInteger('course_id')->nullable(); // NUMBER(10,0) for COURSE_ID
            $table->string('question_code', 255)->nullable(); // VARCHAR2(255 BYTE) for QUESTION_CODE
            $table->longText('question'); // longTex  QUESTION
            $table->string('topic_name', 255)->nullable(); // VARCHAR2(255 BYTE) for TOPIC_NAME
            $table->string('book_reference', 255); // VARCHAR2(255 BYTE) for BOOK_REFERENCE
            $table->string('difficulty_index', 255); // VARCHAR2(255 BYTE) for DIFFICULTY_INDEX
            $table->string('coginitive_level', 255); // VARCHAR2(255 BYTE) for COGNITIVE_LEVEL
            $table->string('importance', 255); // VARCHAR2(255 BYTE) for IMPORTANCE
            $table->string('status', 255)->nullable(); // VARCHAR2(255 BYTE) for STATUS
            $table->timestamp('created_at')->nullable(); // TIMESTAMP(6) for CREATED_AT
            $table->timestamp('updated_at')->nullable(); // TIMESTAMP(6) for UPDATED_AT
            $table->bigInteger('updated_by')->nullable(); // NUMBER(19,0) for UPDATED_BY
            $table->longText('q_note')->nullable(); // CLOB for Q_NOTE
            $table->bigInteger('sub_subject_id')->nullable(); // NUMBER for SUB_SUBJECT_ID
            $table->string('sub_topic_name', 300)->nullable(); // VARCHAR2(300 BYTE) for SUB_TOPIC_NAME
            $table->string('duplication_status', 255)->nullable(); // VARCHAR2(255 BYTE) for DUPLICATION_STATUS
            $table->float('percentage_similarity')->nullable(); // FLOAT for PERCENTAGE_SIMILARITY
            $table->string('q_clo_column', 20)->nullable(); // VARCHAR2(20 BYTE) for Q_CLO_COLUMN
            $table->string('offer_no', 100)->nullable(); // VARCHAR2(100 BYTE) for OFFER_NO

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qb_questions_fest');
    }
}
