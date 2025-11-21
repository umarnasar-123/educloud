<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAppraisalsLevel2EmpEvaluationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_appraisals_level2_emp_evaluation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ha_id');

            $table->integer('grand_totals')->nullable();
            $table->integer('out_of')->nullable();
            $table->integer('normalized_scores')->nullable();
            $table->string('performance_grade')->nullable();

            $table->string('reporting_authority')->nullable();
            $table->string('reporting_authority_id')->nullable();
            $table->string('reporting_authority_desig')->nullable();

            $table->date('sub_date')->nullable();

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
        Schema::dropIfExists('hr_appraisals_level2_emp_evaluation');
    }
}
