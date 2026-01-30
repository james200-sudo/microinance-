<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 50)->unique()->comment('Format: TRX-YYYYMMDD-XXXXX');
            $table->foreignId('account_id')->constrained('accounts')->onDelete('restrict');
            $table->enum('transaction_type', ['depot', 'retrait', 'transfert', 'remboursement_credit']);
            $table->decimal('amount', 15, 2)->comment('Montant en FCFA');
            $table->enum('payment_method', ['cash', 'orange_money', 'mtn_momo', 'virement']);
            
            // Audit du solde
            $table->decimal('balance_before', 15, 2)->comment('Solde avant transaction');
            $table->decimal('balance_after', 15, 2)->comment('Solde après transaction');
            
            // Pour les transferts
            $table->foreignId('recipient_account_id')->nullable()->constrained('accounts')->onDelete('restrict');
            
            // Pour Mobile Money
            $table->string('mobile_transaction_id', 100)->nullable()->comment('ID transaction Orange/MTN');
            
            $table->text('description')->nullable();
            $table->foreignId('performed_by')->constrained('users')->onDelete('restrict');
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('completed');
            $table->timestamps();

            // Index
            $table->index('transaction_number');
            $table->index('account_id');
            $table->index('transaction_type');
            $table->index('payment_method');
            $table->index('status');
            $table->index('created_at');
            $table->index(['account_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
