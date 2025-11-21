<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStdProfileVerificationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('std_profile_verification', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable();
            $table->string('faculty_user_id')->nullable();
            $table->string('faculty_status')->default('Pending')->nullable();
            $table->string('faculty_user_approval_date')->nullable();
            $table->string('acad_user_id')->nullable();
            $table->string('acad_status')->default('Pending')->nullable();
            $table->string('acad_user_approval_date')->nullable();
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
        Schema::dropIfExists('std_profile_verifications');
    }
}
