<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcmAgendaItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acm_agenda_item', function (Blueprint $table) {
            $table->id();
            $table->String('acm_id')->nullable();
            $table->String('acm_agenda_item_no')->nullable();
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
        Schema::dropIfExists('acm_agenda_item');
    }
}
