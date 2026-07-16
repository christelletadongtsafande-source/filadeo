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
        Schema::create('tarifications', function (Blueprint $table) {
            $table->id();
            $table->longText('libelle');
            $table->integer('sequence')->default(1);
            $table->longText('montant');
            $table->enum('type', ['PARTICULIER', 'ENTREPRISE']);
            $table->foreignId('id_offre')->constrained('offres')->onDelete('cascade');
            $table->foreignId('id_pays')->constrained('pays')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarifications');
    }
};
