<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->string('credit_number', 50)->unique()->comment('Format: CRD-YYYY-XXXXX');
            $table->foreignId('client_id')->constrained('clients')->onDelete('restrict');
            $table->foreignId('account_id')->constrained('accounts')->onDelete('restrict')
                  ->comment('Compte de versement du crédit');
            
            // Montants
            $table->decimal('amount', 15, 2)->comment('Montant du crédit en FCFA');
            $table->decimal('interest_rate', 5, 2)->comment('Taux d\'intérêt (%)');
            $table->integer('duration_months')->comment('Durée en mois');
            $table->decimal('total_to_repay', 15, 2)->comment('Capital + intérêts');
            $table->decimal('monthly_payment', 15, 2)->comment('Mensualité calculée');
            $table->decimal('amount_paid', 15, 2)->default(0)->comment('Montant déjà remboursé');
            $table->decimal('balance_remaining', 15, 2)->comment('Reste à payer');
            
            $table->text('purpose')->comment('Objet du crédit');
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'disbursed',
                'active',
                'completed',
                'defaulted'
            ])->default('pending');
            
            // Workflow d'approbation
            $table->foreignId('requested_by')->constrained('users')->onDelete('restrict')
                  ->comment('Agent de crédit ayant créé la demande');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('restrict')
                  ->comment('Superviseur/Directeur ayant approuvé');
            
            // Dates importantes
            $table->date('disbursement_date')->nullable()->comment('Date de déblocage des fonds');
            $table->date('first_payment_date')->nullable()->comment('Date 1er remboursement prévu');
            $table->date('last_payment_date')->nullable()->comment('Date dernier remboursement prévu');
            
            $table->timestamps();

            // Index
            $table->index('credit_number');
            $table->index('client_id');
            $table->index('status');
            $table->index(['client_id', 'status']);
            $table->index('disbursement_date');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credits');
    }
};
