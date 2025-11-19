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
        Schema::create('reservations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('release_schedule_id');
            $table->foreign('release_schedule_id')->references('id')->on('release_schedules');
            $table->unsignedBigInteger('wholesaler_id');
            $table->foreign('wholesaler_id')->references('id')->on('wholesalers');
            $table->string('vehicle_plateno');
            $table->integer('total_heads')->default(0);
            $table->float('amount_per_head')->default(0);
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
        Schema::dropIfExists('reservations');
    }
};
