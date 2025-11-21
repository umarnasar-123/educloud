<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseComparativeStatementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_comparative_statement', function (Blueprint $table) {
            $table->id();
            $table->string('cs_no')->nullable();
            $table->string('rfq_no')->nullable();
            $table->string('company_code')->nullable();
            $table->string('expense_code')->nullable();
            $table->string('no_of_vendors')->nullable();
            $table->string('description')->nullable();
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
        Schema::dropIfExists('purchase_comparative_statement');
    }
}
