<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_id')->constrained('credits')->onDelete('restrict');
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('restrict')
                  ->comment('Transaction associée au remboursement');
            
            $table->decimal('amount', 15, 2)->comment('Montant du paiement en FCFA');
            $table->enum('payment_method', ['cash', 'orange_money', 'mtn_momo', 'virement'])->nullable();
            $table->date('payment_date')->nullable()->comment('Date du paiement');
            
            // Gestion des retards
            $table->integer('late_days')->default(0)->comment('Nombre de jours de retard');
            $table->decimal('penalty_amount', 15, 2)->default(0)->comment('Montant des pénalités');
            
            $table->text('notes')->nullable();
            $table->foreignId('performed_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            // Index
            $table->index('credit_id');
            $table->index('transaction_id');
            $table->index('payment_date');
            $table->index(['credit_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_payments');
    }
};
