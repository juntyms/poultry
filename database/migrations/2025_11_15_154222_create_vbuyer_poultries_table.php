<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vbuyer_poultries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vbuyer_id');
            $table->foreign('vbuyer_id')->references('id')->on('vbuyers');
            $table->unsignedBigInteger('poultry_id');
            $table->foreign('poultry_id')->references('id')->on('poultries');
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
        Schema::dropIfExists('vbuyer_poultries');
    }
};
