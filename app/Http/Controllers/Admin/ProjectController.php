<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('client')
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->client_id, fn($q) => $q->where('client_id', $request->client_id))
            ->when($request->search,    fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $clients  = Client::active()->orderBy('company_name')->get();
        $statuses = Project::$statuses;

        return view('admin.projects.index', compact('projects', 'clients', 'statuses'));
    }

    public function create(Request $request)
    {
        $clients  = Client::active()->orderBy('company_name')->get();
        $statuses = Project::$statuses;
        $selectedClient = $request->client_id ? Client::find($request->client_id) : null;

        return view('admin.projects.create', compact('clients', 'statuses', 'selectedClient'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'          => ['required', 'exists:clients,id'],
            'name'               => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'status'             => ['required', 'in:' . implode(',', array_keys(Project::$statuses))],
            'start_date'         => ['nullable', 'date'],
            'estimated_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'total_amount'       => ['nullable', 'numeric', 'min:0'],
            'currency'           => ['required', 'in:MXN,USD'],
            'notes'              => ['nullable', 'string'],
        ]);

        $project = Project::create($data);

        ActivityLog::record(
            user:        auth()->user(),
            action:      'project.created',
            description: "Proyecto \"{$project->name}\" creado",
            subject:     $project,
            ip:          $request->ip(),
        );

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Proyecto creado correctamente.');
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'documents.uploader',
            'documents.sealer',
            'payments',
        ]);

        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $clients  = Client::active()->orderBy('company_name')->get();
        $statuses = Project::$statuses;

        return view('admin.projects.edit', compact('project', 'clients', 'statuses'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'status'             => ['required', 'in:' . implode(',', array_keys(Project::$statuses))],
            'start_date'         => ['nullable', 'date'],
            'estimated_end_date' => ['nullable', 'date'],
            'actual_end_date'    => ['nullable', 'date'],
            'total_amount'       => ['nullable', 'numeric', 'min:0'],
            'notes'              => ['nullable', 'string'],
        ]);

        $oldStatus = $project->status;
        $project->update($data);

        if ($oldStatus !== $data['status']) {
            ActivityLog::record(
                user:        auth()->user(),
                action:      'project.status_changed',
                description: "Proyecto \"{$project->name}\": {$oldStatus} → {$data['status']}",
                subject:     $project,
                ip:          $request->ip(),
                metadata:    ['from' => $oldStatus, 'to' => $data['status']],
            );
        }

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Proyecto actualizado.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyecto archivado.');
    }
}
