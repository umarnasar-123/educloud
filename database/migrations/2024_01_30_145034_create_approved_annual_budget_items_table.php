<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApprovedAnnualBudgetItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approved_annual_budget_items', function (Blueprint $table) {
            $table->id();
            $table->string('aab_id')->nullable();
            $table->string('project_code')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('faculty_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('item_code')->nullable();
            $table->string('title_of_item')->nullable();
            $table->string('measurement_of_unit')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('per_qty_budget')->nullable();
            $table->string('total_budget_amount')->nullable();
            $table->integer('last_quantity')->nullable();
            $table->string('last_per_qty_budget')->nullable();
            $table->string('last_total_budget_amount')->nullable();
            $table->string('specification_of_item')->nullable();
            $table->string('budget_type_code')->nullable();
            $table->string('budget_group_acc_code')->nullable();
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
        Schema::dropIfExists('approved_annual_budget_items');
    }
}
