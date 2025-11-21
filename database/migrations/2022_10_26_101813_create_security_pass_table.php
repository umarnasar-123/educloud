<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSecurityPassTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('security_pass', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_no');
            $table->string('email');
            $table->string('pic_path');
            $table->string('nic');
            $table->integer('depart_id',false);
            $table->string('std_cms_id');
            $table->string('std_id_expiry');
            $table->string('emp_id');
            $table->string('emp_designation');
            $table->string('engine_no');
            $table->string('vehicle_no');
            $table->string('make');
            $table->string('chasis_no');
            $table->string('model');
            $table->string('type');
            $table->string('color');
            $table->string('previous_vehicle_no');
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
        Schema::dropIfExists('security_pass');
    }
}
