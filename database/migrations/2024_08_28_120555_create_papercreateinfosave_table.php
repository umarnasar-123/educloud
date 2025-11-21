<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePapercreateinfosaveTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('papercreateinfosave', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paper_id'); // Foreign key or reference to a paper ID
            $table->longText('question_info');
            $table->text('question_id');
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
        Schema::dropIfExists('papercreateinfosave');
    }
}
