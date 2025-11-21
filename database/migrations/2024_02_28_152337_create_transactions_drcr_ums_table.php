<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsDrcrUmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions_drcr_ums', function (Blueprint $table) {
            $table->id();
            $table->string('ledger_type')->nullable();
            $table->integer('project_id')->nullable();
            $table->integer('faculty_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('program_id')->nullable();
            $table->date('transaction_date')->nullable();
            $table->integer('transaction_id')->nullable();
            $table->string('student_id')->nullable();
            $table->string('trans_student_id')->nullable();
            $table->integer('issued_voucher_no')->nullable();
            $table->string('cheque_no')->nullable();
            $table->integer('detail_account_id')->nullable();
            $table->string('detail_narration')->nullable();
            $table->string('voucher_type')->nullable();
            $table->integer('dr')->nullable();
            $table->integer('cr')->nullable();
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
        Schema::dropIfExists('transactions_drcr_ums');
    }
}
