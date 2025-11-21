<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaQbankQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sa_qbank_quizzes', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id'); // Kis student ka quiz hai
            $table->string('offer_no', 50); // Offer number
            $table->integer('total_questions'); // Kitne questions diye gaye
            $table->integer('time_limit'); // Time limit (minutes)
            $table->boolean('is_completed')->default(0);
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
        Schema::dropIfExists('sa_qbank_quizzes');
    }
}
