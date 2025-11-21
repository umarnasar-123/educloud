<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestForQuotationItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_for_quotation_item', function (Blueprint $table) {
            $table->id();
            $table->String('rfq_no')->nullable();
            $table->String('item_code')->nullable();
            $table->String('item_title')->nullable();
            $table->string('brand')->nullable();
            $table->string('measurement_unit')->nullable();
            $table->string('qty')->nullable();
            $table->string('item_secification')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request_for_quotation_item');
    }
}
