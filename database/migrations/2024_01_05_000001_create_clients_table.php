<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('account_number', 20)->unique()->comment('Format: MF-YYYY-XXXXX');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('cni_number', 50)->unique()->comment('Numéro CNI unique');
            $table->string('phone', 20);
            $table->string('phone_secondary', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('city', 100);
            $table->enum('activity_type', ['commerce', 'agriculture', 'autre'])->default('commerce');
            $table->text('activity_description')->nullable();
            
            // Documents KYC
            $table->string('photo_path')->nullable()->comment('Chemin photo identité');
            $table->string('cni_front_path')->nullable()->comment('CNI recto');
            $table->string('cni_back_path')->nullable()->comment('CNI verso');
            
            // Métadonnées
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('account_number');
            $table->index('cni_number');
            $table->index('phone');
            $table->index('activity_type');
            $table->index('is_active');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
