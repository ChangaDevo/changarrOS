<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bitácora de acciones del sistema.
     * Registra quién hizo qué y cuándo — útil para auditoría legal.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Qué acción se realizó
            $table->string('action');        // Ej: 'document.approved', 'payment.confirmed'
            $table->string('description');   // Descripción legible

            // Sobre qué objeto se realizó la acción (polymorphic)
            $table->string('subject_type')->nullable();  // Ej: 'App\Models\Document'
            $table->unsignedBigInteger('subject_id')->nullable();

            // Contexto de red
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();

            // Datos adicionales en JSON
            $table->json('metadata')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
