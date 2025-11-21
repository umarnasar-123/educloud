<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_code');
            $table->string('company_name');
            $table->string('company_reg_status');
            $table->string('company_nature');
            $table->string('company_type');
            $table->binary('company_incorporate_certificate');
            $table->string('company_ntn');
            $table->binary('company_ntn_certificate');
            $table->string('company_gst');
            $table->string('company_sst');
            $table->string('company_psw');
            $table->string('company_address');
            $table->integer('company_phone_1');
            $table->integer('company_phone_2');
            $table->integer('company_fax');
            $table->string('company_email_1');
            $table->string('company_email_2');
            $table->string('company_website');
            $table->string('company_currency');
            $table->string('company_country');
            $table->string('company_state');
            $table->string('company_city');
            $table->string('company_project');
            $table->string('company_faculty');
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
        Schema::dropIfExists('companies');
    }
}
