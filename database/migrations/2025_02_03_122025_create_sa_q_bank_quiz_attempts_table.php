<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaQBankQuizAttemptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sa_q_bank_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id'); // Kis student ne attempt kiya
            $table->string('offer_no', 50); // Kis offer ke quiz ka attempt hai
            $table->integer('question_id'); // Kis question ka attempt hai
            $table->integer('selected_option'); // Student ka selected option (1-5)
            $table->boolean('is_correct');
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
        Schema::dropIfExists('sa_q_bank_quiz_attempts');
    }
}
