<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUqr2faLgsrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('uqr_2fa_lgsr', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('emp_id')->unsigned(); // EMP_ID
            $table->string('google2fa_secret', 255)->nullable(); // GOOGLE2FA_SECRET
            $table->timestamp('dnwclue_verified_at', 6)->nullable(); // DNWCLUE_VERIFIED_AT
            $table->tinyInteger('status')->default(0)->comment('0: Inactive, 1: Active');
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
        Schema::dropIfExists('uqr_2fa_lgsr');
    }
}
