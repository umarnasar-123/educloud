<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePettyCashVoucherItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('petty_cash_voucher_items', function (Blueprint $table) {
            $table->id();
            $table->string('pcv_id')->nullable();
            $table->string('department_code')->nullable();
            $table->string('item_code')->nullable();
            $table->string('title_of_item')->nullable();
            $table->string('measurement_of_unit')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('per_qty_budget')->nullable();
            $table->string('total_budget_amount')->nullable();
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('petty_cash_voucher_items');
    }
}
