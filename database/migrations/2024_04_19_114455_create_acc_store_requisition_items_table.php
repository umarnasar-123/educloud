<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccStoreRequisitionItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_store_requisition_items', function (Blueprint $table) {
            $table->id();
            $table->string('sr_no')->nullable();
            $table->string('department_code')->nullable();
            $table->string('item_code')->nullable();
            $table->string('requested_qty')->nullable();
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('acc_store_requisition_items');
    }
}
