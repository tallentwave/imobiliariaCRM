<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->decimal('declared_income', 12, 2)->nullable();
            $table->string('credit_result')->nullable();
            $table->json('references')->nullable();
            $table->text('lawsuits_notes')->nullable();
            $table->enum('status', ['PENDING', 'DONE'])->default('PENDING');
            $table->enum('owner_decision', ['APPROVED', 'REJECTED'])->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_screenings');
    }
};
