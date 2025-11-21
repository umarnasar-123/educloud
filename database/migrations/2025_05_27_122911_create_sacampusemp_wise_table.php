<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSacampusempWiseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sacampusemp_wise', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('emp_id')->unique();
              $table->json('project_ids')->nullable();
              $table->json('faculty_ids')->nullable();
              $table->json('program_ids')->nullable();
              $table->unsignedBigInteger('emp_faculty_id')->nullable();
            $table->integer('status')->default('0');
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
        Schema::dropIfExists('sacampusemp_wise');
    }
}
