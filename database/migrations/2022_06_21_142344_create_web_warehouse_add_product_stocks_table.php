<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebWarehouseAddProductStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('web_warehouse_add_product_stocks', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->decimal('cost',20,2)->nullable()->default(0.00);
            $table->decimal('qty',20,2)->nullable()->default(0.00);
            $table->enum('stock',['IN','OUT'])->nullable();
            $table->string('assigned_to')->nullable();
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
        Schema::dropIfExists('web_warehouse_add_product_stocks');
    }
}
