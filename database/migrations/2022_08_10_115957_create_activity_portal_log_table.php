<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityPortalLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_portal_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_id',false)->nullable();
            $table->string('emp_name',255)->nullable();
            $table->string('department',255)->nullable();
            $table->string('designation',255)->nullable();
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
        Schema::dropIfExists('activity_portal_logs');
    }
}
