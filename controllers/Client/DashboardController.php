<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $client = auth()->user()->client;

        abort_if(! $client, 403, 'No tienes un expediente asignado. Contacta al estudio.');

        $client->load('activeProjects.documents', 'activeProjects.payments');

        // Documentos que requieren acción del cliente
        $pendingDocuments = Document::whereHas('project', fn($q) => $q->where('client_id', $client->id))
            ->where('status', 'sent')
            ->with('project')
            ->latest()
            ->get();

        // Pagos pendientes
        $pendingPayments = Payment::whereHas('project', fn($q) => $q->where('client_id', $client->id))
            ->where('status', 'pending')
            ->with('project')
            ->latest()
            ->get();

        return view('client.dashboard', compact('client', 'pendingDocuments', 'pendingPayments'));
    }
}
