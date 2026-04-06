<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('project.client')
            ->when($request->status,     fn($q) => $q->where('status', $request->status))
            ->when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPending = Payment::where('status', 'pending')->sum('amount');
        $totalPaidMonth = Payment::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)->sum('amount');

        $projects = Project::with('client')->active()->get();

        return view('admin.payments.index', compact('payments', 'totalPending', 'totalPaidMonth', 'projects'));
    }

    public function create(Request $request)
    {
        $projects = Project::with('client')->active()->get();
        $selectedProject = $request->project_id ? Project::with('documents')->find($request->project_id) : null;

        return view('admin.payments.create', compact('projects', 'selectedProject'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id'  => ['required', 'exists:projects,id'],
            'document_id' => ['nullable', 'exists:documents,id'],
            'concept'     => ['required', 'string', 'max:255'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'currency'    => ['required', 'in:MXN,USD'],
            'due_date'    => ['nullable', 'date'],
            'notes'       => ['nullable', 'string'],
        ]);

        $payment = Payment::create($data);

        ActivityLog::record(
            user:        auth()->user(),
            action:      'payment.created',
            description: "Cobro \"{$payment->concept}\" generado por \${$payment->amount}",
            subject:     $payment,
            ip:          $request->ip(),
        );

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Cobro generado correctamente.');
    }

    public function show(Payment $payment)
    {
        $payment->load('project.client', 'document');
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        abort_if($payment->isPaid(), 403, 'Un pago ya confirmado no puede editarse.');
        $projects = Project::with('client')->active()->get();
        return view('admin.payments.edit', compact('payment', 'projects'));
    }

    public function update(Request $request, Payment $payment)
    {
        abort_if($payment->isPaid(), 403, 'Un pago ya confirmado no puede editarse.');

        $data = $request->validate([
            'concept'  => ['required', 'string', 'max:255'],
            'amount'   => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['nullable', 'date'],
            'notes'    => ['nullable', 'string'],
        ]);

        $payment->update($data);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Cobro actualizado.');
    }

    public function destroy(Payment $payment)
    {
        abort_if($payment->isPaid(), 403, 'No se puede eliminar un pago confirmado.');
        $payment->update(['status' => 'cancelled']);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Cobro cancelado.');
    }

    /**
     * El admin confirma un pago manualmente.
     */
    public function confirm(Request $request, Payment $payment)
    {
        abort_if(! $payment->isPending(), 422, 'Este cobro ya fue procesado.');

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
            'receipt'   => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')
                ->store("receipts/project-{$payment->project_id}", 'local');
        }

        $payment->confirmManual($data['reference'], $receiptPath);

        ActivityLog::record(
            user:        auth()->user(),
            action:      'payment.confirmed',
            description: "Pago \"{$payment->concept}\" confirmado. Ref: {$data['reference']}",
            subject:     $payment,
            ip:          $request->ip(),
        );

        return back()->with('success', 'Pago confirmado correctamente.');
    }
}
