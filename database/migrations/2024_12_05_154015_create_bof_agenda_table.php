<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBofAgendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bof_agenda', function (Blueprint $table) {
            $table->id();
            $table->String('bof_no')->nullable();
            $table->String('date_of_bof')->nullable();
            $table->String('faculty_id')->nullable();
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
        Schema::dropIfExists('bof_agenda');
    }
}
