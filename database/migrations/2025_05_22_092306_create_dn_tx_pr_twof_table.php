<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
class CreateDnTxPrTwofTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dn_tx_pr_twof', function (Blueprint $table) {
             $table->id();
            $table->bigInteger('emp_id')->unsigned(); // EMP_ID
            $table->string('google2fa_secret', 255)->nullable(); // GOOGLE2FA_SECRET
            $table->timestamp('dnwclue_verified_at', 6)->nullable()->default(DB::raw('CURRENT_TIMESTAMP(6)'));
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
        Schema::dropIfExists('dn_tx_pr_twof');
    }
}
