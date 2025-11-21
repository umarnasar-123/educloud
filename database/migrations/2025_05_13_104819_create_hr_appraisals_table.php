<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hr_appraisals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_id');
            $table->string('payscale')->nullable();
            $table->string('pay_grade')->nullable();
            $table->string('position')->nullable();
            $table->string('faculty')->nullable();
            $table->string('department')->nullable();
            $table->string('nature_of_employment')->nullable();
            $table->string('report_type')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();


        });
    }

    public function down()
    {
        Schema::dropIfExists('hr_appraisals');
    }
};