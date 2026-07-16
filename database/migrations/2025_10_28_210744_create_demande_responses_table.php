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
        Schema::create('demande_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_demande')->constrained('demandes')->onDelete('cascade');
            $table->text('reponse');
            $table->foreignId('id_admin')->constrained('users')->onDelete('cascade'); // l’admin qui a répondu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_responses');
    }
};
