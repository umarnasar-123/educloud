<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseComparativeStatementVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_comparative_statement_vendors', function (Blueprint $table) {
            $table->id();
            $table->string('rfq_id')->nullable();
            $table->string('vendor_id')->nullable();
            $table->string('cs_status')->nullable();
            $table->string('status')->nullable();
            $table->string('rejected_qty')->nullable();
            $table->string('required_qty')->nullable();
            $table->string('total_qty')->nullable();
            $table->string('total')->nullable();
            $table->string('discount')->nullable();
            $table->string('all_total')->nullable();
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
        Schema::dropIfExists('purchase_comparative_statement_vendors');
    }
}
