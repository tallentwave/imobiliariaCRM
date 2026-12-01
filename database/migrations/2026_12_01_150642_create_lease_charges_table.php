<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lease_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_id')->constrained()->cascadeOnDelete();
            $table->date('reference_month');
            $table->date('due_date');
            $table->decimal('rent', 12, 2);
            $table->decimal('condo_fee', 12, 2)->default(0);
            $table->decimal('iptu', 12, 2)->default(0);
            $table->decimal('other', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->enum('status', ['OPEN', 'PAID', 'LATE', 'CANCELLED'])->default('OPEN');
            $table->timestamps();

            $table->unique(['lease_id', 'reference_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lease_charges');
    }
};
