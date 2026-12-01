<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category');
            $table->text('description');
            $table->enum('priority', ['BAIXA', 'MEDIA', 'ALTA', 'URGENTE'])->default('MEDIA');
            $table->enum('status', ['OPEN', 'IN_PROGRESS', 'DONE'])->default('OPEN');
            $table->timestamp('sla_due_at')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->enum('payer', ['TENANT', 'OWNER'])->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('overdue_alerted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
