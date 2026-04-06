<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata'   => 'array',
            'created_at' => 'datetime',
        ];
    }

    // ───────── Factory method ─────────

    /**
     * Registra una acción en la bitácora de forma sencilla.
     *
     * Uso:
     *   ActivityLog::record($user, 'document.sealed', 'Contrato sellado', $document, $request->ip());
     */
    public static function record(
        ?User   $user,
        string  $action,
        string  $description,
        ?Model  $subject  = null,
        ?string $ip       = null,
        array   $metadata = []
    ): self {
        return static::create([
            'user_id'      => $user?->id,
            'action'       => $action,
            'description'  => $description,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->id,
            'ip_address'   => $ip,
            'user_agent'   => request()->userAgent(),
            'metadata'     => !empty($metadata) ? json_encode($metadata) : null,
            'created_at'   => now(),
        ]);
    }

    // ───────── Relaciones ─────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    // ───────── Scopes ─────────

    public function scopeForSubject($query, Model $subject)
    {
        return $query->where('subject_type', get_class($subject))
                     ->where('subject_id', $subject->id);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }
}
