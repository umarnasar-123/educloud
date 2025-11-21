<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccVoucherAssignBankForPaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_voucher_assign_bank_for_payment', function (Blueprint $table) {
            $table->id();
            $table->string('vt_code')->nullable();
            $table->string('voucher_id')->nullable();
            $table->string('sub_gl_acc_code')->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('acc_voucher_assign_bank_for_payment');
    }
}
