<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('oeuvres', function (Blueprint $table) {
            $table->id('idOeuvre');
            $table->string('nom');
            $table->string('description');
            $table->integer('annee');
            $table->foreignId('idArtiste')->references('idArtiste')->on('artistes')->nullable();
            // $table->foreignId('idArtiste')->constrained();
            $table->foreignId('idCategorie')->references('idCategorie')->on('categories')->nullable();
            // $table->foreignId('idCategorie')->constrained();
            $table->string('image');
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oeuvres');
    }
};
