<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploaded_by')->constrained('users'); // admin que subió el doc

            $table->string('name');
            $table->text('description')->nullable();

            // Tipo de documento
            $table->enum('type', [
                'contract',   // Contrato firmado
                'quote',      // Cotización
                'advance',    // Avance de diseño (imagen/video)
                'delivery',   // Entrega final
                'other',      // Otro
            ]);

            // Estado del documento (flujo: draft → sent → approved/rejected)
            $table->enum('status', [
                'draft',     // Borrador (admin lo subió pero no lo ha enviado)
                'sent',      // Enviado al cliente para revisión
                'approved',  // Aprobado por el cliente
                'sealed',    // Sellado e inmutable (aprobado y bloqueado)
                'rejected',  // Rechazado, se requieren cambios
            ])->default('draft');

            // Datos del archivo
            $table->string('file_path');         // Ruta en storage
            $table->string('file_name');         // Nombre original del archivo
            $table->string('file_type', 50);     // MIME type
            $table->unsignedBigInteger('file_size')->default(0); // Bytes

            // Versioning
            $table->unsignedSmallInteger('version')->default(1);

            // Sellado — cuando el cliente aprueba el documento
            $table->timestamp('sealed_at')->nullable();
            $table->string('sealed_ip', 45)->nullable();   // IP del cliente que aprobó
            $table->foreignId('sealed_by')->nullable()->constrained('users'); // user_id del cliente

            // Para avances multimedia que son links externos (YouTube/Vimeo)
            $table->string('external_url')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
