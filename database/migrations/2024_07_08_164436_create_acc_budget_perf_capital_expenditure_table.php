<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBudgetPerfCapitalExpenditureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_budget_perf_capital_expenditure', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->nullable();
            $table->string('date')->nullable();
            $table->string('budget_year')->nullable();
                   $table->string('other_expenses_institute')->nullable();
                   $table->integer('other_expenses_budget')->nullable();
                   $table->integer('other_expenses_actual')->nullable();
                   $table->integer('other_expenses_projected')->nullable();
                   $table->integer('other_expenses_actual_projected')->nullable();
                   $table->integer('other_expenses_surplus')->nullable();
                   $table->string('other_expenses_utilized')->nullable();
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
        Schema::dropIfExists('acc_budget_perf_capital_expenditure');
    }
}
