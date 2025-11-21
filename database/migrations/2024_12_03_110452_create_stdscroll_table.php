<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStdscrollTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stdscroll', function (Blueprint $table) {
            $table->id();
            $table->String('auto_code')->nullable();
            $table->String('convo_year')->nullable();
            $table->String('held_on')->nullable();
            $table->String('conferred_by')->nullable();
            $table->String('enroll_no')->nullable();
            $table->String('student_name')->nullable();
            $table->String('f_name')->nullable();
            $table->String('dob')->nullable();
            $table->String('degree_code')->nullable();
            $table->String('degree_short_name')->nullable();
            $table->String('institute')->nullable();
            $table->String('exam_year')->nullable();
            $table->String('session')->nullable();
            $table->String('degree_number')->nullable();
            $table->String('degree_date')->nullable();
            $table->String('status')->nullable();
            $table->String('convo_number')->nullable();
            $table->String('convo_date')->nullable();
            $table->String('position')->nullable();
            $table->String('hk_shaheed_medal')->nullable();
            $table->String('cgpa_marks')->nullable();
            $table->String('std_batch')->nullable();
            $table->String('print_status')->nullable();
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
        Schema::dropIfExists('stdscroll');
    }
}
