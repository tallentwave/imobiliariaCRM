<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owner_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_charge_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->decimal('gross', 12, 2);
            $table->decimal('admin_fee', 12, 2);
            $table->decimal('net', 12, 2);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['lease_charge_id', 'owner_contact_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_payouts');
    }
};
