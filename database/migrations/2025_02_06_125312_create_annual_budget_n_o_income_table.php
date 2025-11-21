<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetNOIncomeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('annual_budget_n_o_income')) {
            Schema::create('annual_budget_n_o_income', function (Blueprint $table) {
                $table->id();
                $table->string('company_code')->nullable();
                $table->string('budget_year')->nullable();
                $table->string('from_date')->nullable();
                $table->string('to_date')->nullable();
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
        Schema::dropIfExists('annual_budget_n_o_income');
    }
}
