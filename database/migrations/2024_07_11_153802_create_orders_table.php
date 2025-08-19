<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_customer');
            $table->date('required_date')->nullable();
            $table->string('ship_address', 255)->nullable();
            $table->string('ship_state', 255)->nullable();
            $table->string('ship_postal_code', 255)->nullable();
            $table->string('status', 255);
            $table->timestamps();

            // Definir la clave foránea
            $table->foreign('id_customer')->references('id')->on('customers')->onDelete('cascade');
        
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
