<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetOtherIncomeItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_budget_other_income_items', function (Blueprint $table) {
            $table->id();
            $table->string('paboi_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('item_code')->nullable();
            $table->string('item_quantity')->nullable();
            $table->string('item_rate')->nullable();
            $table->string('actual_income')->nullable();
            $table->string('quantity')->nullable();
            $table->string('rate')->nullable();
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
        Schema::dropIfExists('annual_budget_other_income_items');
    }
}
