<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAppraisalsHodEvaluationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_appraisal_hod_evaluation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ha_id');
            $table->string('reporting_authority_id');
            $table->string('reporting_authority_name');
            $table->string('reporting_authority_desig')->nullable();
            $table->date('emp_date')->nullable();

            // 25 questions (q1 to q25)
            for ($i = 1; $i <= 25; $i++) {
                $table->integer("q$i")->nullable();
            }

            $table->integer('grand_totals')->nullable();
            $table->integer('out_of')->nullable();
            $table->integer('normalized_scores')->nullable();

            $table->text('personality_traits')->nullable();
            $table->string('r')->nullable();
            $table->text('agreed_targets')->nullable();
            $table->string('performance_grade')->nullable();
            $table->string('promotion_criteria')->nullable();
            $table->text('recommendations_for')->nullable();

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
        Schema::dropIfExists('hr_appraisals_hod_evaluation');
    }
}
