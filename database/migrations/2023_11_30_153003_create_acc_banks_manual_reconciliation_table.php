<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccBanksManualReconciliationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_banks_manual_reconciliation', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_bank_branch')->nullable();
            $table->string('assign_bank_account')->nullable();
            $table->date('transaction_date')->nullable();
            $table->string('transaction_id')->nullable();
            $table->date('value_date')->nullable();
            $table->string('instrument_no')->nullable();
            $table->string('document_no')->nullable();
            $table->string('pv_no')->nullable();
            $table->string('post_instrument_no')->nullable();
            $table->string('dr')->nullable();
            $table->string('cr')->nullable();
            // $table->string('balance')->nullable();
            // $table->string('descriptions')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('acc_banks_manual_reconciliation');
    }
}
