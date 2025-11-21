<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePettyCashVoucherTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('petty_cash_voucher', function (Blueprint $table) {
            $table->id();
            $table->string('pcv_no')->nullable();
            $table->date('date')->nullable();
            $table->string('company_code')->nullable();
            $table->string('project_code')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('total_amount')->nullable();
            $table->string('saved_as')->nullable();
            $table->string('created_by')->nullable();
            $table->integer('items')->nullable();
            $table->tinyInteger('is_active')->nullable();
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
        Schema::dropIfExists('petty_cash_voucher');
    }
}
