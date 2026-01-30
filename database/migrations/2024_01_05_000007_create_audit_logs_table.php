<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')
                  ->comment('Utilisateur ayant effectué l\'action');
            
            $table->string('action', 100)->comment('Type d\'action: created, updated, deleted, etc.');
            $table->string('model', 100)->comment('Modèle concerné: Client, Transaction, Credit, etc.');
            $table->unsignedBigInteger('model_id')->nullable()->comment('ID de l\'enregistrement');
            
            // Stockage des changements en JSON
            $table->json('old_values')->nullable()->comment('Valeurs avant modification');
            $table->json('new_values')->nullable()->comment('Nouvelles valeurs');
            
            // Métadonnées de la requête
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamp('created_at')->useCurrent();

            // Index
            $table->index('user_id');
            $table->index('action');
            $table->index('model');
            $table->index(['model', 'model_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
