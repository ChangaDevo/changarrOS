<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_clients'       => Client::active()->count(),
            'active_projects'     => Project::active()->count(),
            'pending_approvals'   => Document::where('status', 'sent')->count(),
            'pending_payments'    => Payment::where('status', 'pending')->sum('amount'),
        ];

        // Proyectos activos con sus clientes
        $activeProjects = Project::with('client')
            ->active()
            ->latest()
            ->take(5)
            ->get();

        // Documentos esperando aprobación del cliente
        $pendingDocuments = Document::with(['project.client'])
            ->where('status', 'sent')
            ->latest()
            ->take(5)
            ->get();

        // Cobros vencidos
        $overduePayments = Payment::with('project.client')
            ->where('status', 'pending')
            ->whereDate('due_date', '<', now())
            ->latest()
            ->take(5)
            ->get();

        // Ingresos del mes actual
        $monthlyIncome = Payment::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        return view('admin.dashboard', compact(
            'stats',
            'activeProjects',
            'pendingDocuments',
            'overduePayments',
            'monthlyIncome',
        ));
    }
}
