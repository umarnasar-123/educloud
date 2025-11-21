<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHodEmpEvaluationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hod_emp_evaluation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ha_id');

            // 25 questions
            for ($i = 1; $i <= 25; $i++) {
                $table->integer("q$i")->nullable();
            }

            $table->integer('grand_totals')->nullable();
            $table->integer('out_of')->nullable();
            $table->integer('normalized_scores')->nullable();
            $table->text('personality_traits')->nullable();
            $table->string('performance_pen_picture')->nullable();
            $table->json('agreed_targets')->nullable();
            $table->string('performance_grade')->nullable();
            $table->string('promotion_criteria')->nullable();
            $table->text('recommendations_for')->nullable();

            $table->string('reporting_authority')->nullable();
            $table->string('reporting_authority_id')->nullable();
            $table->string('reporting_authority_desig')->nullable();

            $table->date('emp_date')->nullable();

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
        Schema::dropIfExists('hod_emp_evaluation');
    }
}
