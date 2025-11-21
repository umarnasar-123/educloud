<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccTypeOfInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_type_of_inventory', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->nullable();
            $table->string('head_code')->nullable();
            $table->string('group_code')->nullable();
            $table->string('type_code')->nullable();
            $table->string('type_name')->nullable();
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
        Schema::dropIfExists('acc_type_of_inventory');
    }
}
