<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccAdvancePaymentToEmployeeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_advance_payment_to_employee', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->integer('rfap_no')->unique(); // RFAP Number
            $table->string('company_code', ); // Company Code
            $table->string('emp_id', 20); // Employee ID
            $table->date('rfap_date'); // RFAP Date
            $table->float('advance_amount'); // Advance Amount
            $table->string('sub_gl_acc_code'); // Sub GL Account Code
            $table->text('description'); // Description
            $table->string('created_by', 50); // Created By
            $table->string('updated_by', 50)->nullable(); // Updated By
            $table->timestamps(); // Created At & Updated At
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('acc_advance_payment_to_employee');
    }
}
