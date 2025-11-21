<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestForQuotationByVendorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_for_quotation_by_vendor', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_id')->nullable();
            $table->string('rfqv_no')->nullable();
            $table->string('company_code')->nullable();
            $table->string('gl_acc_code')->nullable();
            $table->string('rfq_no')->nullable();
            $table->string('status')->nullable();
            $table->string('total_amount')->nullable();
            $table->string('discount')->nullable();

            $table->string('created_by')->nullable();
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
        Schema::dropIfExists('request_for_quotation_by_vendor');
    }
}
