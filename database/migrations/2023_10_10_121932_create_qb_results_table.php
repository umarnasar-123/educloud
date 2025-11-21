<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_results', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');
            $table->integer('offer_no');
            $table->integer('course_id');
            $table->integer('theory_marks');
            $table->integer('opse_marks');
            $table->integer('ie_marks');
            $table->integer('total_marks');
            $table->integer('entry_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('qb_results');
    }
}
