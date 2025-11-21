<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBasartopicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('basartopics', function (Blueprint $table) {
            $table->id();
            $table->string('basar_no')->nullable();
            $table->string('program_name')->nullable();
            $table->string('faculty_id')->nullable(); // fixed typo from "facuty_id"
            $table->string('basar_topic')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps(); // Automatically adds both 'created_at' and 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('basartopics');
    }
}
