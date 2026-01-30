<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->enum('type', ['cni', 'passeport', 'permis_conduire', 'kbis', 'autre']);
            $table->string('numero_document');
            $table->string('chemin_fichier');
            $table->date('date_expiration')->nullable();
            $table->enum('statut_verification', ['en_attente', 'verifie', 'rejete'])->default('en_attente');
            $table->text('raison_rejet')->nullable();
            $table->timestamps();
            
            $table->unique(['client_id', 'type']);
            $table->index('statut_verification');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_documents');
    }
};
