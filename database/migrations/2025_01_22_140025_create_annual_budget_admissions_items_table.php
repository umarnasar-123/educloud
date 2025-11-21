<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetAdmissionsItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('annual_budget_admissions_items')) {
            Schema::create('annual_budget_admissions_items', function (Blueprint $table) {
                $table->id();
                $table->string('paba_id')->nullable();
                $table->string('budget_year')->nullable();
                $table->string('institute_code')->nullable();
                $table->string('programs_id')->nullable();
                $table->string('programs')->nullable();
                $table->string('budget_fall')->nullable();
                $table->string('budget_spring')->nullable();
                $table->string('budget_admission')->nullable();
                // $table->string('budget_admission_amount')->nullable();
                $table->string('actual_fall')->nullable();
                $table->string('projected_spring')->nullable();
                $table->string('actual_projected')->nullable();
                // $table->string('actual_admission_amount')->nullable();
                $table->string('increase')->nullable();
                $table->string('decrease')->nullable();
                $table->string('fee_fall')->nullable();
                $table->string('fee_spring')->nullable();
                $table->string('spring_1st_semester')->nullable();
                $table->string('total')->nullable();
                $table->string('surplus_fall')->nullable();
                $table->string('surplus_spring')->nullable();
                $table->string('status')->default('Active')->nullable();
                $table->string('created_by')->nullable();
                $table->string('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('annual_budget_admissions_items');
    }
}
