<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->integer('q_id');
            $table->string('opt1');
            $table->string('opt1_status');
            $table->string('opt2');
            $table->string('opt2_status');
            $table->string('opt3');
            $table->string('opt3_status');
            $table->string('opt4');
            $table->string('opt4_status');
            $table->string('opt5');
            $table->string('opt5_status');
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
        Schema::dropIfExists('answers');
    }
}
