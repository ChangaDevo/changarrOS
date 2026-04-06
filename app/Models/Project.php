<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'name',
        'description',
        'status',
        'start_date',
        'estimated_end_date',
        'actual_end_date',
        'total_amount',
        'currency',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date'         => 'date',
            'estimated_end_date' => 'date',
            'actual_end_date'    => 'date',
            'total_amount'       => 'decimal:2',
        ];
    }

    // Estados disponibles con su etiqueta y color Bootstrap
    public static array $statuses = [
        'quoting'        => ['label' => 'Cotizando',      'badge' => 'secondary'],
        'in_development' => ['label' => 'En desarrollo',  'badge' => 'primary'],
        'in_review'      => ['label' => 'En revisión',    'badge' => 'warning'],
        'approved'       => ['label' => 'Aprobado',       'badge' => 'success'],
        'finished'       => ['label' => 'Finalizado',     'badge' => 'dark'],
        'paused'         => ['label' => 'En pausa',       'badge' => 'info'],
        'cancelled'      => ['label' => 'Cancelado',      'badge' => 'danger'],
    ];

    // ───────── Relaciones ─────────

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class)->latest();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    // ───────── Scopes ─────────

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['finished', 'cancelled']);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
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

    public function getTotalPaidAttribute(): float
    {
        return $this->payments->where('status', 'paid')->sum('amount');
    }

    public function getTotalPendingAttribute(): float
    {
        return $this->payments->where('status', 'pending')->sum('amount');
    }

    public function getBalanceDueAttribute(): float
    {
        return $this->total_amount - $this->total_paid;
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total_amount <= 0) return 0;
        return (int) min(100, ($this->total_paid / $this->total_amount) * 100);
    }

    // ───────── Helpers ─────────

    public function hasPendingApprovals(): bool
    {
        return $this->documents()
            ->where('status', 'sent')
            ->exists();
    }
}
