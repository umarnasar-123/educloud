<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetOtherEmpItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_budget_other_emp_items', function (Blueprint $table) {
            $table->id();
            $table->string('paboe_id')->nullable();
            $table->string('designation')->nullable();
            $table->string('routes_rate_per_month')->nullable();
            $table->string('no_of_exist_std')->nullable();
            $table->string('no_of_new_intake')->nullable();
            $table->string('total_no_of_std')->nullable();
            $table->string('budget_income_exist_std')->nullable();
            $table->string('budget_income_new_std')->nullable();
            $table->string('total_budget_income')->nullable();
            $table->string('budget_month')->nullable();
            $table->string('budget_income')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status')->nullable()->default('Active');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('annual_budget_other_emp_items');
    }
}
