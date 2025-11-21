<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetOtherFeeIncomeItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_budget_other_fee_income_items', function (Blueprint $table) {
            $table->id();
            $table->string('pabofi_id')->nullable();
            $table->string('other_fee_items')->nullable();
            $table->string('no_of_std')->nullable();
            $table->string('per_std_rates')->nullable();
            $table->string('budget_income')->nullable();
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
        Schema::dropIfExists('annual_budget_other_fee_income_items');
    }
}
