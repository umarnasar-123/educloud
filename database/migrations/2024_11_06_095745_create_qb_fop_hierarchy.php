<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQbFopHierarchy extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qb_fop_hierarchies', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_id');
            $table->integer('course_id');
            $table->integer('level_id')->nullable();
            $table->integer('level_no')->nullable();
            $table->integer('level_type')->nullable();
            $table->integer('faculty_id')->nullable();
            $table->integer('project_id')->nullable();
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
        Schema::dropIfExists('qb_fop_hierarchies');
    }
}
