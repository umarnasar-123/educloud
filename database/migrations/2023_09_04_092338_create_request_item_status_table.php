<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestItemStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('WEB_WAREHOUSE_INDENT_PURCHASE_ITEMS_STATUSES', function (Blueprint $table) {
            $table->id();
            $table->integer('indent_id');
            $table->integer('indent_item_id');
            $table->string('status');
            $table->integer('approved_by');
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
        Schema::dropIfExists('request_item_status');
    }
}
