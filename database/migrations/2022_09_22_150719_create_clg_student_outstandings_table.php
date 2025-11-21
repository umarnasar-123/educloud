<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClgStudentOutstandingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clg_student_outstandings', function (Blueprint $table) {
            $table->id();
            $table->integer('std_id',false);
            $table->string('total_outstanding');
            $table->string('receive_outstanding');
            $table->enum('status', ['Y','N'])->default('N');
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
        Schema::dropIfExists('clg_student_outstandings');
    }
}
