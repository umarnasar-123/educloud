<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbHierarchyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_hierarchy', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_id');
            $table->integer('level_id')->nullable();
            $table->integer('level_no')->nullable();
            $table->integer('level_type')->nullable();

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
        Schema::dropIfExists('qb_hierarchy');
    }
}
