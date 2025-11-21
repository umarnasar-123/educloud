<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSigningHierarchyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('signing_hierarchy', function (Blueprint $table) {
            $table->id();
            $table->integer('form_no')->nullable();
            $table->string('form_type')->nullable();
            $table->integer('step')->nullable();
            $table->string('status')->nullable();
            $table->string('sign_by')->nullable();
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
        Schema::dropIfExists('signing_hierarchy');
    }
}
