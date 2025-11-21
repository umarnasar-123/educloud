<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSafacultyEdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('safaculty_eds', function (Blueprint $table) {
            $table->id();
            $table->string('project_id', 255)->nullable(); //
            $table->bigInteger('faculty_id')->unsigned(); // EMP_ID
            $table->string('faculty', 255)->nullable(); //
            $table->string('faculty_no', 255)->nullable(); //
            $table->bigInteger('program_id')->unsigned(); // EMP_ID
            $table->string('program', 255)->nullable(); //
            $table->string('offer_no', 255)->nullable(); //
            $table->string('course_id', 255)->nullable(); //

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
        Schema::dropIfExists('safaculty_eds');
    }
}
