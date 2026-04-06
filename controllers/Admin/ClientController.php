<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::with('user', 'activeProjects')
            ->when($request->search, fn($q) =>
                $q->where('company_name', 'like', "%{$request->search}%")
                  ->orWhere('contact_name', 'like', "%{$request->search}%")
                  ->orWhere('rfc', 'like', "%{$request->search}%")
            )
            ->when($request->status, fn($q) =>
                $q->where('is_active', $request->status === 'active')
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name'   => ['required', 'string', 'max:255'],
            'rfc'            => ['nullable', 'string', 'max:13', 'unique:clients'],
            'contact_name'   => ['required', 'string', 'max:255'],
            'contact_email'  => ['required', 'email', 'unique:users,email'],
            'contact_phone'  => ['nullable', 'string', 'max:20'],
            'address'        => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($data) {
            // Crear usuario del cliente
            $user = User::create([
                'name'     => $data['contact_name'],
                'email'    => $data['contact_email'],
                'password' => Hash::make($data['password']),
                'role'     => 'client',
            ]);

            // Crear expediente del cliente
            Client::create([
                'user_id'        => $user->id,
                'company_name'   => $data['company_name'],
                'rfc'            => $data['rfc'] ?? null,
                'contact_name'   => $data['contact_name'],
                'contact_email'  => $data['contact_email'],
                'contact_phone'  => $data['contact_phone'] ?? null,
                'address'        => $data['address'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
            ]);
        });

        return redirect()->route('admin.clients.index')
            ->with('success', 'Cliente creado correctamente. Se generaron sus credenciales de acceso.');
    }

    public function show(Client $client)
    {
        $client->load([
            'user',
            'projects.documents',
            'projects.payments',
        ]);

        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'company_name'   => ['required', 'string', 'max:255'],
            'rfc'            => ['nullable', 'string', 'max:13', 'unique:clients,rfc,' . $client->id],
            'contact_name'   => ['required', 'string', 'max:255'],
            'contact_phone'  => ['nullable', 'string', 'max:20'],
            'address'        => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
            'is_active'      => ['boolean'],
        ]);

        $client->update($data);

        // Actualizar nombre en la tabla users también
        $client->user->update(['name' => $data['contact_name']]);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Expediente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        // Soft delete — no borra nada permanentemente
        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Cliente archivado.');
    }
}
