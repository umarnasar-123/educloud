<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrTransportAgreementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tr_transport_agreement', function (Blueprint $table) {
            $table->id();
            $table->String('assign_company')->nullable();
            $table->string('assign_head_of_transport')->nullable();
            $table->string('assign_transport_type')->nullable();
            $table->string('assign_transport_nature')->nullable();
            $table->string('start_date_agreement')->nullable();
            $table->string('expiry_date_agreement')->nullable();
            $table->string('assign_sub_gl_expense')->nullable();
            $table->string('assign_vendor_account')->nullable();
            $table->string('upload_agreement')->nullable();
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
        Schema::dropIfExists('tr_transport_agreement');
    }
}
