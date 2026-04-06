<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'rfc',
        'contact_name',
        'contact_email',
        'contact_phone',
        'address',
        'internal_notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ───────── Relaciones ─────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function activeProjects()
    {
        return $this->hasMany(Project::class)
            ->whereNotIn('status', ['finished', 'cancelled']);
    }

    // ───────── Scopes ─────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ───────── Accessors ─────────

    /**
     * Cuánto se le ha cobrado al cliente en total (pagos confirmados).
     */
    public function getTotalPaidAttribute(): float
    {
        return $this->projects()
            ->with('payments')
            ->get()
            ->flatMap->payments
            ->where('status', 'paid')
            ->sum('amount');
    }

    /**
     * Cuánto tiene pendiente de pago.
     */
    public function getTotalPendingAttribute(): float
    {
        return $this->projects()
            ->with('payments')
            ->get()
            ->flatMap->payments
            ->where('status', 'pending')
            ->sum('amount');
    }
}
