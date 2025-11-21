<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestPurchaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->string('rpo_id')->nullable();
            $table->date('date')->nullable();
            $table->string('ref_pc_no')->nullable();
            $table->string('cs_no')->nullable();
            $table->string('loi_no')->nullable();
            $table->string('rfq_no')->nullable();
            $table->string('project_id')->nullable();
            $table->string('institute_id')->nullable();
            $table->string('faculty_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('item_code')->nullable();
            $table->string('brand')->nullable();
            $table->string('measurement_uit')->nullable();
            $table->string('required_qty')->nullable();
            $table->string('item_specification')->nullable();
            $table->string('delivery_location')->nullable();
            $table->string('status')->nullable()->default('Active');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('request_purchase_order_items');
    }
}
