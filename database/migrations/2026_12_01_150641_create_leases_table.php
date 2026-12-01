<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('deal_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tenant_contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->date('starts_at');
            $table->date('ends_at');
            $table->decimal('rent_amount', 12, 2);
            $table->unsignedTinyInteger('due_day');
            $table->enum('adjustment_index', ['IGPM', 'IPCA'])->default('IGPM');
            $table->date('next_adjustment_at')->nullable();
            $table->enum('guarantee_type', ['SEGURO_FIANCA', 'CAPITALIZACAO', 'CAUCAO', 'FIADOR'])->nullable();
            $table->date('guarantee_expires_at')->nullable();
            $table->decimal('admin_fee_percent', 5, 2)->default(10);
            $table->enum('status', ['ACTIVE', 'ENDED', 'TERMINATED'])->default('ACTIVE');
            $table->timestamp('adjustment_alerted_at')->nullable();
            $table->timestamp('guarantee_alerted_at')->nullable();
            $table->timestamp('end_alerted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
