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
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->enum('type', ['installment', 'payment'])->default('payment')->after('performed_by');
            $table->integer('numero_echeance')->nullable()->after('type');
            $table->date('date_echeance')->nullable()->after('numero_echeance');
            $table->decimal('principal_amount', 15, 2)->nullable()->after('date_echeance');
            $table->decimal('interest_amount', 15, 2)->nullable()->after('principal_amount');
            $table->enum('status', ['pending', 'paid', 'partially_paid'])->default('pending')->after('interest_amount');
            $table->foreignId('transaction_id')->nullable()->change(); // Make it nullable for scheduled items
        });
    }

    public function down(): void
    {
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->dropColumn(['type', 'numero_echeance', 'date_echeance', 'principal_amount', 'interest_amount', 'status']);
        });
    }
};
