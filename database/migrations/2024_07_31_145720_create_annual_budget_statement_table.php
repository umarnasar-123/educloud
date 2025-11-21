<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualBudgetStatementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_budget_statement', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->nullable();
            $table->string('budget_year')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('date')->nullable();
            $table->string('total')->nullable();
            $table->string('fhms')->nullable();
            $table->string('hdh')->nullable();
            $table->string('huh')->nullable();
            $table->string('hunb')->nullable();
            $table->string('rhcn')->nullable();
            $table->string('dpt')->nullable();
            $table->string('fem')->nullable();
            $table->string('fop')->nullable();
            $table->string('hmiiph')->nullable();
            $table->string('festmc')->nullable();
            $table->string('festcc')->nullable();
            $table->string('fmscc')->nullable();
            $table->string('fmsmc')->nullable();
            $table->string('fhss')->nullable();
            $table->string('fol')->nullable();
            $table->string('ic')->nullable();
            $table->string('admin')->nullable();
            $table->string('trns')->nullable();
            $table->string('hubh')->nullable();
            $table->string('hugh')->nullable();
            $table->string('bagh')->nullable();
            $table->string('msd')->nullable();
            $table->string('husd')->nullable();
            $table->string('buhl')->nullable();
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
        Schema::dropIfExists('annual_budget_statement');
    }
}
