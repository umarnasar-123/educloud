<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClgExamReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clg_exam_reports', function (Blueprint $table) {
            $table->id();
            $table->integer('mark_id',false);
            $table->integer('std_id',false);
            $table->integer('obtained_marks',false);
            $table->string('std_percent');
            $table->string('std_grade');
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
        Schema::dropIfExists('clg_exam_reports');
    }
}
