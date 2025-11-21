<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBosAgendaItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bos_agenda_items', function (Blueprint $table) {
            $table->id();
            $table->String('bos_id')->nullable();
            $table->String('bos_agenda_item_no')->nullable();
            $table->String('description')->nullable();
            $table->String('created_by')->nullable();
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
        Schema::dropIfExists('bos_agenda_items');
    }
}
