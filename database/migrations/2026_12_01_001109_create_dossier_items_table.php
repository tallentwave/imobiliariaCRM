<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossier_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dossier_id')->constrained('property_dossiers')->cascadeOnDelete();
            $table->enum('type', [
                'MATRICULA', 'CERTIDAO_ONUS', 'CERTIDOES_PROPRIETARIO', 'IPTU',
                'CONDOMINIO', 'AVERBACAO', 'IDENTIDADE_PROPRIETARIO',
            ]);
            $table->enum('status', ['PENDING', 'OK', 'ISSUE', 'NA'])->default('PENDING');
            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['dossier_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossier_items');
    }
};
