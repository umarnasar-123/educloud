<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePettyCashReimbursementAdviceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('petty_cash_reimbursement_advice_items', function (Blueprint $table) {
            $table->id();
            $table->string('pcra_id')->nullable();
            $table->string('pcv_no')->nullable();
            $table->string('bank_title')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('branch_code')->nullable();
            $table->string('account_no')->nullable();
            $table->string('department_code')->nullable();
            $table->string('item_code')->nullable();
            $table->string('title_of_item')->nullable();
            $table->string('measurement_of_unit')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('per_qty_budget')->nullable();
            $table->string('total_budget_amount')->nullable();
            $table->string('remarks')->nullable();
            $table->string('bill')->nullable();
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
        Schema::dropIfExists('petty_cash_reimbursement_advice_items');
    }
}
