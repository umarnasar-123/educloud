<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentGuestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_guest', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id',false)->nullable();
            $table->string('guest_name')->nullable();
            $table->string('guest_nic')->nullable();
            $table->string('guest_relation')->nullable();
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
        Schema::dropIfExists('student_guest');
    }
}
