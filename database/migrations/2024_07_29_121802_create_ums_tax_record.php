<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmsTaxRecord extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ums_tax_record', function (Blueprint $table) {
            $table->id();
            $table->string('Employee_Name')->nullable();
            $table->string('Emp_code')->nullable();
            $table->string('Designation')->nullable();
            $table->string('Address')->nullable();
            $table->string('Years')->nullable();
            $table->string('Project')->nullable();
            $table->string('Faculty')->nullable();
            $table->string('Department')->nullable();
            $table->string('NTN')->nullable();
            $table->string('CNIC')->nullable();
            $table->string('Section')->nullable();
            $table->string('Tax_code')->nullable();
            $table->string('On_account')->nullable();
            $table->string('Tax_salary')->nullable();
            $table->string('Deposit_date')->nullable();
            $table->string('Cheque')->nullable();
            $table->string('Bank')->nullable();
            $table->string('City')->nullable();
            $table->string('Tax_amount')->nullable();
            $table->string('CPR')->nullable();
            $table->string('PSID')->nullable();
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
        Schema::dropIfExists('ums_tax_record');
    }
}
