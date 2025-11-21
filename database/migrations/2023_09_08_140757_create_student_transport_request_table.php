<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentTransportRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_transport_request', function (Blueprint $table) {
            $table->id();
            $table->String('student_id')->nullable();
            $table->date('req_date')->nullable();
            $table->time('req_time')->nullable();
            $table->String('req_type')->nullable();
            $table->String('req_location')->nullable();
            $table->String('req_status')->nullable();
            $table->String('req_sharing_std_id')->nullable();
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
        Schema::dropIfExists('student_transport_request');
    }
}
