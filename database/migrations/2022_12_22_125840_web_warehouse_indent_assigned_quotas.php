<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WebWarehouseIndentAssignedQuotas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('WEB_WAREHOUSE_INDENT_ASSIGNED_QUOTAS', function (Blueprint $table) {
            $table->id();
            $table->integer('dept_id',false);
            $table->integer('product_id',false);
            $table->integer('allowed_qty',false)->nullable();
            $table->string('status')->nullable();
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
        //
    }
}
