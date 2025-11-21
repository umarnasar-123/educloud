<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbDentalModuleYearsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_dental_module_years', function (Blueprint $table) {
            $table->id();
            $table->string('years');
            $table->integer('program_id');
            $table->integer('Faculty_id');
            $table->integer('Project_id');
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
        Schema::dropIfExists('qb_dental_module_years');
    }
}
