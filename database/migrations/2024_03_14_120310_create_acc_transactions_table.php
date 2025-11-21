<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id');
            $table->string('voucher_type');
            $table->string('entry_user');
            $table->date('entry_date');
            $table->time('entry_time');
            $table->string('ledger_type');
            $table->string('beneficiary_id');
            $table->string('payment_mode');
            $table->string('created_by');
            $table->string('company_code');
            $table->date('transaction_date');
            $table->date('payment_date');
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
        Schema::dropIfExists('acc_transactions');
    }
}
