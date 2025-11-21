<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccTransactionsDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_transactions_detail', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->nullable();
            $table->string('voucher_no')->nullable();
            $table->string('project_code')->nullable();
            $table->string('department_code')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('sub_gl_acc_code')->nullable();
            $table->string('wht')->nullable();
            $table->string('wht_debit_amount')->nullable();
            $table->string('wht_credit_amount')->nullable();
            $table->string('credit_amount')->nullable();
            $table->text('remarks')->nullable();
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
        Schema::dropIfExists('acc_transactions_detail');
    }
}
