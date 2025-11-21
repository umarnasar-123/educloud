<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOldSysDegreeTitleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('old_sys_degree_title', function (Blueprint $table) {
            $table->id();
            $table->String('code')->nullable();
            $table->String('faculty_code')->nullable();
            $table->String('full_name')->nullable();
            $table->String('short_name')->nullable();
            $table->String('based_on')->nullable();
            $table->String('type')->nullable();
            $table->String('duration')->nullable();
            $table->String('status')->nullable();
            $table->String('sys_date')->nullable();
            $table->String('user_id')->nullable();
            $table->String('flag')->nullable();
            $table->String('terminal')->nullable();
            $table->String('order_by')->nullable();
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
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
        Schema::dropIfExists('old_sys_degree_title');
    }
}
