<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');

            // El pago puede estar asociado a un documento de cotización
            $table->foreignId('document_id')->nullable()->constrained()->nullOnDelete();

            $table->string('concept');          // Ej: "Anticipo 50%", "Pago parcial", "Liquidación"
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('MXN');

            // Estado del cobro
            $table->enum('status', [
                'pending',   // Cobro generado, esperando pago
                'paid',      // Pago confirmado
                'cancelled', // Cobro cancelado
            ])->default('pending');

            // Fecha límite de pago
            $table->date('due_date')->nullable();

            // Cuando se confirma el pago
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_reference')->nullable(); // Referencia del comprobante

            // Comprobante de pago subido por el cliente o admin
            $table->string('receipt_path')->nullable();

            // QR CoDi — se usará en Fase 5
            $table->string('codi_reference')->nullable();
            $table->text('codi_qr_data')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
