<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('restrict');
            $table->enum('account_type', ['epargne', 'courant'])->default('epargne');
            $table->decimal('balance', 15, 2)->default(0)->comment('Solde actuel en FCFA');
            $table->decimal('interest_rate', 5, 2)->nullable()->comment('Taux d\'intérêt annuel (%)');
            $table->decimal('overdraft_limit', 15, 2)->nullable()->comment('Découvert autorisé (compte courant)');
            $table->boolean('is_active')->default(true);
            $table->date('opened_at')->comment('Date d\'ouverture du compte');
            $table->timestamps();

            // Index
            $table->index('client_id');
            $table->index('account_type');
            $table->index('is_active');
            $table->index(['client_id', 'account_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
