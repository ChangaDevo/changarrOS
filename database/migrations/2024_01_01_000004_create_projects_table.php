<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->text('description')->nullable();

            // Estados del proyecto según la especificación
            $table->enum('status', [
                'quoting',        // Cotizando
                'in_development', // En Desarrollo
                'in_review',      // En Revisión (cliente revisando avances)
                'approved',       // Aprobado por el cliente
                'finished',       // Finalizado y cerrado
                'paused',         // En pausa
                'cancelled',      // Cancelado
            ])->default('quoting');

            $table->date('start_date')->nullable();
            $table->date('estimated_end_date')->nullable();
            $table->date('actual_end_date')->nullable();

            // Monto total del proyecto (definido en la cotización)
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('MXN');

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
