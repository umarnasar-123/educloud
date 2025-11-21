<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_subject_marks', function (Blueprint $table) {
            $table->id();
            $table->integer('module_id');
            $table->integer('subject_id');
            $table->integer('sub_subject_id');
            $table->integer('theory_marks');
            $table->integer('ospe_marks');
            $table->integer('ie_marks');
            $table->integer('total_marks');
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
        Schema::dropIfExists('subject_marks');
    }
}
