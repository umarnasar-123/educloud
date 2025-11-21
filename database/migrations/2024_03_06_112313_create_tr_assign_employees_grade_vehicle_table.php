<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrAssignEmployeesGradeVehicleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tr_assign_employees_grade_vehicle', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_head_of_transport')->nullable();
            $table->string('assign_transport_type')->nullable();
            $table->string('assign_transport_nature')->nullable();
            $table->string('route_details')->nullable();
            $table->string('route_distance_km')->nullable();
            $table->string('title_of_vehicle')->nullable();
            $table->string('no_of_seats')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->string('chasis_no')->nullable();
            $table->string('engine_no')->nullable();
            $table->string('vehicle_no')->nullable();
            $table->string('assign_route_number')->nullable();
            $table->string('assign_grade_from')->nullable();
            $table->string('assign_grade_to')->nullable();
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
        Schema::dropIfExists('tr_assign_employees_grade_vehicle');
    }
}
