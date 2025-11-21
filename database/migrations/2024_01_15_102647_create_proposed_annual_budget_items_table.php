<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposedAnnualBudgetItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposed_annual_budget_items', function (Blueprint $table) {
            $table->id();
            $table->string('pab_id')->nullable();
            $table->string('department_code')->nullable();
            $table->string('budget_group_acc_code')->nullable();
           $table->string('item_code')->nullable();
           $table->string('title_of_item')->nullable();
           $table->string('measurement_of_unit')->nullable();
           $table->integer('quantity')->nullable();
           $table->string('per_qty_budget')->nullable();
           $table->string('total_budget_amount')->nullable();
           $table->string('specification_of_item')->nullable();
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
        Schema::dropIfExists('proposed_annual_budget_items');
    }
}
