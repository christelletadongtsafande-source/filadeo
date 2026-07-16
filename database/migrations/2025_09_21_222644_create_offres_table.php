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
        Schema::create('offres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            
            // Champs HTML
            $table->longText('objectif')->nullable();
            $table->longText('services_inclus')->nullable();
            $table->longText('cible')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            //$table->unsignedBigInteger('demandes')->default(0); // si tu veux compter aussi les demandes

            $table->boolean('published')->default(false);
            $table->foreignId('id_pole')->constrained('poles')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};
