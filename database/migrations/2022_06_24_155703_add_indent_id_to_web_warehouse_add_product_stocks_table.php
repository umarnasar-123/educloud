<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndentIdToWebWarehouseAddProductStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('web_warehouse_add_product_stocks', function (Blueprint $table) {
            $table->integer('indent_id')->after('stock')->nullable();
            $table->integer('vendor_id')->after('assigned_to')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('web_warehouse_add_product_stocks', function (Blueprint $table) {
            //
        });
    }
}
