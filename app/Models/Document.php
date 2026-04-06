<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'uploaded_by',
        'name',
        'description',
        'type',
        'status',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'version',
        'sealed_at',
        'sealed_ip',
        'sealed_by',
        'external_url',
    ];

    protected function casts(): array
    {
        return [
            'sealed_at' => 'datetime',
            'file_size' => 'integer',
            'version'   => 'integer',
        ];
    }

    public static array $types = [
        'contract' => ['label' => 'Contrato',       'icon' => 'file-earmark-text'],
        'quote'    => ['label' => 'Cotización',      'icon' => 'file-earmark-richtext'],
        'advance'  => ['label' => 'Avance',          'icon' => 'file-earmark-image'],
        'delivery' => ['label' => 'Entrega final',   'icon' => 'file-earmark-check'],
        'other'    => ['label' => 'Otro',            'icon' => 'file-earmark'],
    ];

    public static array $statuses = [
        'draft'    => ['label' => 'Borrador',        'badge' => 'secondary'],
        'sent'     => ['label' => 'Enviado',         'badge' => 'primary'],
        'approved' => ['label' => 'Aprobado',        'badge' => 'success'],
        'sealed'   => ['label' => 'Sellado',         'badge' => 'dark'],
        'rejected' => ['label' => 'Con cambios',     'badge' => 'danger'],
    ];

    // ───────── Relaciones ─────────

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function sealer()
    {
        return $this->belongsTo(User::class, 'sealed_by');
    }

    // ───────── Lógica de sellado ─────────

    /**
     * Sella el documento como aprobado e inmutable.
     * Una vez sellado, ningún usuario puede modificarlo.
     */
    public function seal(User $user, string $ip): bool
    {
        if ($this->isSealed()) {
            return false; // Ya está sellado
        }

        $this->update([
            'status'    => 'sealed',
            'sealed_at' => now(),
            'sealed_ip' => $ip,
            'sealed_by' => $user->id,
        ]);

        // Registrar en bitácora
        ActivityLog::record(
            user:        $user,
            action:      'document.sealed',
            description: "Documento \"{$this->name}\" sellado y aprobado",
            subject:     $this,
            ip:          $ip,
        );

        return true;
    }

    /**
     * Marca el documento como enviado al cliente para revisión.
     */
    public function sendToClient(): void
    {
        if ($this->status === 'draft') {
            $this->update(['status' => 'sent']);
        }
    }

    /**
     * El cliente rechaza el documento (solicita cambios).
     */
    public function reject(User $user, string $ip): void
    {
        $this->update(['status' => 'rejected']);

        ActivityLog::record(
            user:        $user,
            action:      'document.rejected',
            description: "Documento \"{$this->name}\" marcado con cambios solicitados",
            subject:     $this,
            ip:          $ip,
        );
    }

    // ───────── Helpers de estado ─────────

    public function isSealed(): bool
    {
        return $this->status === 'sealed';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function canBeModified(): bool
    {
        // Un documento sellado NO puede modificarse bajo ninguna circunstancia
        return ! $this->isSealed();
    }

    public function isImage(): bool
    {
        return str_starts_with($this->file_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->file_type === 'application/pdf';
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->file_type, 'video/');
    }

    public function hasExternalUrl(): bool
    {
        return ! empty($this->external_url);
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

    public function getTypeLabelAttribute(): string
    {
        return self::$types[$this->type]['label'] ?? $this->type;
    }

    public function getTypeIconAttribute(): string
    {
        return self::$types[$this->type]['icon'] ?? 'file-earmark';
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024)       return $bytes . ' B';
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }

    public function getUrlAttribute(): string
    {
        if ($this->hasExternalUrl()) {
            return $this->external_url;
        }
        return Storage::url($this->file_path);
    }
}
