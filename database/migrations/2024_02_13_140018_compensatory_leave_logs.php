<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CompensatoryLeaveLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compensatory_leave_logs', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id')->nullable();
            $table->string('create_date')->nullable();
            $table->string('expire_date')->nullable();
            $table->string('entry_date')->nullable();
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
        Schema::dropIfExists('compensatory_leave_logs');
    }
}
