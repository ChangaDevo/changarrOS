<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function show(Document $document)
    {
        // El cliente solo puede ver documentos de sus propios proyectos
        $this->authorizeClientDocument($document);

        // Solo puede ver documentos que le fueron enviados (no borradores)
        abort_if($document->isDraft(), 403, 'Este documento aún no está disponible.');

        $document->load('project', 'uploader');

        return view('client.documents.show', compact('document'));
    }

    /**
     * El cliente aprueba y sella el documento.
     * Esta es la acción más crítica del sistema — una vez sellado, es inmutable.
     */
    public function approve(Request $request, Document $document)
    {
        $this->authorizeClientDocument($document);

        abort_if(! $document->isSent(), 422, 'Este documento no está pendiente de aprobación.');

        $sealed = $document->seal(auth()->user(), $request->ip());

        if (! $sealed) {
            return back()->with('error', 'No se pudo sellar el documento. Intenta de nuevo.');
        }

        return back()->with('success',
            '✅ Documento aprobado y sellado correctamente. ' .
            'Este documento queda registrado con fecha ' . now()->format('d/m/Y H:i') . '.'
        );
    }

    /**
     * El cliente rechaza el documento y solicita cambios.
     */
    public function reject(Request $request, Document $document)
    {
        $this->authorizeClientDocument($document);

        abort_if(! $document->isSent(), 422, 'Este documento no está pendiente de revisión.');
        abort_if($document->isSealed(), 403, 'Un documento sellado no puede rechazarse.');

        $document->reject(auth()->user(), $request->ip());

        return back()->with('info',
            'Se notificó al estudio que solicitaste cambios en este documento.'
        );
    }

    /**
     * Verifica que el documento pertenezca a un proyecto del cliente autenticado.
     */
    private function authorizeClientDocument(Document $document): void
    {
        $clientId = auth()->user()->client?->id;
        abort_if(
            $document->project->client_id !== $clientId,
            403,
            'No tienes acceso a este documento.'
        );
    }
}
