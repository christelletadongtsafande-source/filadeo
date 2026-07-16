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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
             $table->foreignId('id_offre')->constrained('offres')->onDelete('cascade');
            $table->foreignId('id_tarification')->constrained('tarifications')->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->longText('message')->nullable();
            $table->timestamp('last_reminder_at')->nullable(); // pour la relance
            $table->enum('status', ['EN_ATTENTE','TRAITEE','REJETEE'])->default('EN_ATTENTE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
