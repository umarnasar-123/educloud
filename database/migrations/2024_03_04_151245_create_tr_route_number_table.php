<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrRouteNumberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tr_route_number', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_head_of_transport')->nullable();
            $table->string('assign_transport_type')->nullable();
            $table->string('route_code')->nullable();
            $table->string('route_title')->nullable();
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
        Schema::dropIfExists('tr_route_number');
    }
}
