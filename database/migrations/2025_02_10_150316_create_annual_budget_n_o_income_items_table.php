<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetNOIncomeItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('annual_budget_n_o_income_items')) {
            Schema::create('annual_budget_n_o_income_items', function (Blueprint $table) {
                $table->id();
                $table->integer('pabnoi_id');
                $table->string('description')->nullable();
                $table->string('pre_budget_income')->nullable();
                $table->string('actual_income')->nullable();
                $table->string('budget_income')->nullable();
                $table->string('surplus')->nullable();
                $table->string('percentage')->nullable();
                $table->string('status')->default('Active')->nullable();
                $table->string('created_by')->nullable();
                $table->string('updated_by')->nullable();
                $table->timestamps();
            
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
        Schema::dropIfExists('annual_budget_n_o_income_items');
    }
}
