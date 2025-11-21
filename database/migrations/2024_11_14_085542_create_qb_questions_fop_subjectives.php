<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbQuestionsFopSubjectives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_questions_fop_subjectives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('faculty_id')->nullable();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->timestamps();
            $table->string('question_code', 255)->nullable();
            $table->text('question'); // CLOB equivalent in Laravel
            $table->string('topic_name', 255)->nullable();
            $table->string('book_reference', 255)->nullable();
            $table->string('difficulty_index', 255)->nullable();
            $table->string('cognitive_level', 255)->nullable();
            $table->string('importance', 255)->nullable();
            $table->string('status', 255)->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->text('q_note')->nullable(); // CLOB equivalent in Laravel
            $table->unsignedBigInteger('sub_subject_id')->nullable();
            $table->string('sub_topic_name', 300)->nullable();
            $table->string('duplication_status', 255)->nullable();
            $table->decimal('percentage_similarity', 8, 2)->nullable();
            $table->string('q_clo_column', 20)->nullable();
            $table->string('offer_no', 100)->nullable();
            $table->string('q_plo_column', 20)->nullable();
            $table->unsignedBigInteger('image_id')->nullable();
            $table->float('q_marks')->nullable();
            $table->string('none_ob', 20)->nullable();
            $table->timestamp('edit_time', 6)->nullable();
            $table->string('fop_paper_type', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qb_questions_fop_subjectives');
    }
}
