<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDegreeSerialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('degree_serial', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable();
            $table->string('enrollment_no')->nullable();
            $table->string('degree_serial_no')->nullable();
            $table->string('print_status')->nullable();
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
        Schema::dropIfExists('degree_serial');
    }
}
