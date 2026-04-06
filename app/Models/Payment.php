<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'document_id',
        'concept',
        'amount',
        'currency',
        'status',
        'due_date',
        'paid_at',
        'payment_reference',
        'receipt_path',
        'codi_reference',
        'codi_qr_data',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount'   => 'decimal:2',
            'due_date' => 'date',
            'paid_at'  => 'datetime',
        ];
    }

    public static array $statuses = [
        'pending'   => ['label' => 'Pendiente',  'badge' => 'warning'],
        'paid'      => ['label' => 'Pagado',      'badge' => 'success'],
        'cancelled' => ['label' => 'Cancelado',   'badge' => 'danger'],
    ];

    // ───────── Relaciones ─────────

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    // ───────── Lógica de pago ─────────

    /**
     * Confirma el pago manualmente (Fase 1: sin integración bancaria).
     */
    public function confirmManual(string $reference, ?string $receiptPath = null): void
    {
        $this->update([
            'status'            => 'paid',
            'paid_at'           => now(),
            'payment_reference' => $reference,
            'receipt_path'      => $receiptPath,
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isOverdue(): bool
    {
        return $this->isPending()
            && $this->due_date
            && \Carbon\Carbon::parse($this->due_date)->isPast();
    }

    // ───────── Accessors ─────────

    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->status]['label'] ?? $this->status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::$statuses[$this->status]['badge'] ?? 'secondary';
    }

    public function getAmountFormattedAttribute(): string
    {
        return '$' . number_format($this->amount, 2) . ' ' . $this->currency;
    }

    public function getReceiptUrlAttribute(): ?string
    {
        return $this->receipt_path ? Storage::url($this->receipt_path) : null;
    }
}
