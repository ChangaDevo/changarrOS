<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = Document::with('project.client', 'uploader')
            ->when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->when($request->status,     fn($q) => $q->where('status', $request->status))
            ->when($request->type,       fn($q) => $q->where('type', $request->type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $projects = Project::with('client')->active()->get();

        return view('admin.documents.index', compact('documents', 'projects'));
    }

    public function create(Request $request)
    {
        $projects = Project::with('client')->active()->get();
        $selectedProject = $request->project_id
            ? Project::find($request->project_id)
            : null;

        return view('admin.documents.create', compact('projects', 'selectedProject'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id'   => ['required', 'exists:projects,id'],
            'name'         => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'type'         => ['required', 'in:contract,quote,advance,delivery,other'],
            'external_url' => ['nullable', 'url'],
            'file'         => ['required_without:external_url', 'nullable',
                File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov'])
                    ->max(100 * 1024), // 100 MB
            ],
        ]);

        $filePath  = null;
        $fileName  = null;
        $fileType  = null;
        $fileSize  = 0;

        if ($request->hasFile('file')) {
            $file      = $request->file('file');
            $filePath  = $file->store("documents/project-{$data['project_id']}", 'local');
            $fileName  = $file->getClientOriginalName();
            $fileType  = $file->getMimeType();
            $fileSize  = $file->getSize();
        }

        $document = Document::create([
            'project_id'  => $data['project_id'],
            'uploaded_by' => auth()->id(),
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'type'        => $data['type'],
            'status'      => 'draft',
            'file_path'   => $filePath,
            'file_name'   => $fileName,
            'file_type'   => $fileType,
            'file_size'   => $fileSize,
            'external_url'=> $data['external_url'] ?? null,
            'version'     => 1,
        ]);

        ActivityLog::record(
            user:        auth()->user(),
            action:      'document.created',
            description: "Documento \"{$document->name}\" subido",
            subject:     $document,
            ip:          $request->ip(),
        );

        return redirect()->route('admin.documents.show', $document)
            ->with('success', 'Documento subido correctamente.');
    }

    public function show(Document $document)
    {
        $document->load('project.client', 'uploader', 'sealer');
        $logs = ActivityLog::forSubject($document)->with('user')->latest('created_at')->get();

        return view('admin.documents.show', compact('document', 'logs'));
    }

    public function edit(Document $document)
    {
        abort_if($document->isSealed(), 403, 'Un documento sellado no puede editarse.');

        return view('admin.documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        abort_if($document->isSealed(), 403, 'Un documento sellado no puede editarse.');

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $document->update($data);

        return redirect()->route('admin.documents.show', $document)
            ->with('success', 'Documento actualizado.');
    }

    public function destroy(Document $document)
    {
        abort_if($document->isSealed(), 403, 'Un documento sellado no puede eliminarse.');

        if ($document->file_path) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Documento eliminado.');
    }

    /**
     * Envía el documento al cliente para que lo revise y apruebe.
     */
    public function sendToClient(Request $request, Document $document)
    {
        abort_if(! $document->isDraft(), 422, 'Solo se pueden enviar documentos en borrador.');

        $document->sendToClient();

        ActivityLog::record(
            user:        auth()->user(),
            action:      'document.sent',
            description: "Documento \"{$document->name}\" enviado al cliente para revisión",
            subject:     $document,
            ip:          $request->ip(),
        );

        // TODO Fase 4: disparar notificación por correo al cliente
        // Notification::send($document->project->client->user, new DocumentSentNotification($document));

        return back()->with('success', 'Documento enviado al cliente para revisión.');
    }

    /**
     * Descarga el archivo del documento (solo admin).
     */
    public function download(Document $document)
    {
        abort_if(! $document->file_path, 404);
        abort_if(! Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download(
            $document->file_path,
            $document->file_name,
        );
    }
}
