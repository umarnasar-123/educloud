<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOldSysScrollTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('old_sys_scroll', function (Blueprint $table) {
            $table->id();
            $table->String('code')->nullable();
            $table->String('scroll_master_code')->nullable();
            $table->String('enrol_no')->nullable();
            $table->String('name')->nullable();
            $table->String('fname')->nullable();
            $table->String('birth_date')->nullable();
            $table->String('degree_code')->nullable();
            $table->String('last_exam_date')->nullable();
            $table->String('sess')->nullable();
            $table->String('degree_number')->nullable();
            $table->String('degree_date')->nullable();
            $table->String('status')->nullable();
            $table->String('convo_form_rcvng_date')->nullable();
            $table->String('convo_form_number')->nullable();
            $table->String('sys_date')->nullable();
            $table->String('user_id')->nullable();
            $table->String('flag')->nullable();
            $table->String('terminal')->nullable();
            $table->String('position_flag')->nullable();
            $table->String('hss_medal')->nullable();
            $table->String('cgpa')->nullable();
            $table->String('student_batch')->nullable();
            $table->String('seat_no')->nullable();
            $table->String('printing')->nullable();
            $table->String('gender')->nullable();
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('old_sys_scroll');
    }
}
