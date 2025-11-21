<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmsDentalAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ums_dental_appointments', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('alt_phone_no')->nullable();
            $table->string('tel_phone_no')->nullable();
            $table->string('patient_id')->nullable();
            $table->integer('age')->nullable();
            $table->string('gender')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('doctor_id')->nullable();
            $table->integer('treatment_id')->nullable();
            $table->date('appointment_date')->nullable();
            $table->time('time_from')->nullable();
            $table->time('time_to')->nullable();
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
        Schema::dropIfExists('ums_dental_appointments');
    }
}
