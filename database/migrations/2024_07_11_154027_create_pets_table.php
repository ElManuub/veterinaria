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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->String('name', 255);
            $table->string('breed', 255);
            $table->date('birth_date')->nullable();
            $table->unsignedBigInteger('id_customer'); // Clave foránea
            $table->string('gender', 255);
            $table->string('species', 255);
            $table->text('description')->nullable();
            $table->string('status', 255);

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
        Schema::dropIfExists('pets');
    }
};
