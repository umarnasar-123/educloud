<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaQbankQuizQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sa_qbank_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('quiz_id'); // Kis quiz ka question hai
            $table->integer('question_id'); // Kis question ka hai
            $table->string('option_order', 20);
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
        Schema::dropIfExists('sa_qbank_quiz_questions');
    }
}
