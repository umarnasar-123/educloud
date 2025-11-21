<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmConsumerNoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('um_consumer_no', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->String('assign_head_utility')->nullable();
            $table->String('assign_utility_type')->nullable();
            $table->String('assign_utility_group')->nullable();
            $table->String('consumer_no_code')->nullable();
            $table->String('consumer_no_title')->nullable();
            $table->String('status')->nullable()->default('Active');
            $table->String('created_by')->nullable();
            $table->String('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('um_consumer_no');
    }
}
