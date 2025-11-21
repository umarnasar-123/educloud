<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAppraisalHierarchyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_appraisal_hierarchy', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_id', );
            $table->integer('project_id');
            $table->integer('faculty_id');
            $table->integer('department_id');
            $table->string('emp_category');
            $table->integer('level_no')->nullable();
            $table->integer('level_emp_id')->nullable();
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
        Schema::dropIfExists('hr_appraisal_hierarchy');
    }
}
