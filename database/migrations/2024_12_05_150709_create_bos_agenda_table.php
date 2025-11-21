<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBosAgendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bos_agenda', function (Blueprint $table) {
            $table->id();
            $table->String('bos_no')->nullable();
            $table->String('date_of_bos')->nullable();
            $table->String('faculty_id')->nullable();
            $table->String('depart_id')->nullable();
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
        Schema::dropIfExists('bos_agenda');
    }
}
