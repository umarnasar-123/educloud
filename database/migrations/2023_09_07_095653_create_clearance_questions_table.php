<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClearanceQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clearance_questions', function (Blueprint $table) {
            
            $table->id();
            $table->mediumInteger('clearance_id');
            $table->string('question_one',191);
            $table->mediumText('question_one_comment')->nullable();
            $table->string('question_two',191);
            $table->mediumText('question_two_comment')->nullable();
            $table->string('question_three',191);
            $table->mediumText('question_three_comment')->nullable();
            $table->string('question_four',191);
            $table->string('question_five',191);
            $table->mediumText('question_five_comment')->nullable();
            $table->string('question_six',191);
            $table->string('you_expected',191);
            $table->mediumText('expected_comment')->nullable();
            $table->string('work_load',191);
            $table->string('recommendation',191);
            $table->mediumText('suggestion')->nullable();
            $table->string('acknowledgement',191);
            $table->string('rehire',191);
            $table->text('rehire_detail')->nullable();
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
        Schema::dropIfExists('clearance_questions');
    }
}
