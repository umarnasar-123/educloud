<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BasarsItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('basars_items', function (Blueprint $table) {
            $table->id();
            $table->String('item_no')->nullable();
            $table->String('basar_no')->nullable();
            $table->String('title')->nullable();
            $table->String('description')->nullable();
            $table->String('discussion')->nullable();
            $table->String('resolution')->nullable();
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
        Schema::dropIfExists('basars_items');
    }
}
