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
        Schema::create('appointment_notes', function (Blueprint $table) {
            $table->id();

            $table->text('data');
            $table->unsignedBigInteger('id_appointment');
            $table->unsignedBigInteger('id_pet');
            $table->unsignedBigInteger('id_customer');
            $table->string('status', 255); 

            $table->timestamps();

            $table->foreign('id_appointment')->references('id')->on('appointments')->onDelete('cascade');
            $table->foreign('id_pet')->references('id')->on('pets')->onDelete('cascade');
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
        Schema::dropIfExists('appointment_notes');
    }
};
