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
        Schema::create('release_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vbuyer_poultry_id');
            $table->foreign('vbuyer_poultry_id')->references('id')->on('vbuyer_poultries');
            $table->unsignedBigInteger('poultry_id');
            $table->foreign('poultry_id')->references('id')->on('poultries');
            $table->timestamp('date_of_release');
            $table->integer('allocation_total');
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
        Schema::dropIfExists('release_schedules');
    }
};
