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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');          // Nom du site
            $table->string('logo')->nullable();   // Logo (URL ou chemin)
            $table->string('slogan')->nullable(); // Slogan
            $table->string('email')->nullable();  // Email de contact
            $table->string('phone1')->nullable();  // Téléphone1
            $table->string('phone2')->nullable();  // Téléphone2
            $table->string('address')->nullable();// Adresse
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->longText('heureOuverture')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
