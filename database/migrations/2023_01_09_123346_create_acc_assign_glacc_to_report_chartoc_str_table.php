<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAssignGlaccToReportChartocStrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_assign_glacc_to_report_chartoc_str', function (Blueprint $table) {
            $table->id();
            $table->String('company')->nullable();
            $table->String('chart_of_acc_id')->nullable();
            $table->String('report_head_title')->nullable();
            $table->String('report_class')->nullable();
            $table->String('p_head_acc')->nullable();
            $table->String('assign_head_acc')->nullable();
            $table->String('head_acc_type')->nullable();
            $table->String('group_acc')->nullable();
            $table->String('gl_acc')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('acc_assign_glacc_to_report_chartoc_str');
    }
}
