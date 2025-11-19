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
        Schema::create('wholesaler_loadings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wholesaler_id');
            $table->foreign('wholesaler_id')->references('id')->on('wholesalers');
            $table->timestamp('date_of_loading');
            $table->boolean('is_loaded')->default(0);
            $table->float('sequence');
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
        Schema::dropIfExists('wholesaler_loadings');
    }
};
