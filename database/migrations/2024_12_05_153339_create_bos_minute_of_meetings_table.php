<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBosMinuteOfMeetingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bos_minute_of_meeting', function (Blueprint $table) {
            $table->id();
            $table->String('bos_id')->nullable();
            $table->String('bos_agenda_id')->nullable();
            $table->String('discussion')->nullable();
            $table->String('resolution')->nullable();
            $table->String('send_to_bof')->nullable();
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
        Schema::dropIfExists('bos_minute_of_meeting');
    }
}
