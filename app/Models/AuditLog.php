<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Color-coded presentation metadata for read-only Audit Log badges.
     */
    public function badgeMeta(): array
    {
        return match ($this->action) {
            'login_password', 'login_fingerprint', 'login_failed', 'login_locked_out' => match ($this->action) {
                'login_password', 'login_fingerprint' => [
                    'label' => strtoupper(str_replace('_', ' ', $this->action)),
                    'classes' => 'bg-emerald-500/15 border-emerald-500/35 text-emerald-400',
                ],
                default => [
                    'label' => strtoupper(str_replace('_', ' ', $this->action)),
                    'classes' => 'bg-rose-500/15 border-rose-500/35 text-rose-400',
                ],
            },
            'logout', 'sessions_revoked', 'fingerprint_removed' => [
                'label' => strtoupper(str_replace('_', ' ', $this->action)),
                'classes' => 'bg-slate-700/60 border-slate-600 text-slate-300',
            ],
            'password_changed', 'email_changed', 'fingerprint_added', 'staff_created', 'staff_enabled', 'staff_password_reset', 'database_backup_downloaded', 'catalog_exported' => [
                'label' => strtoupper(str_replace('_', ' ', $this->action)),
                'classes' => 'bg-sky-500/15 border-sky-500/35 text-sky-400',
            ],
            'staff_disabled', 'staff_deleted', 'product_deleted', 'category_deleted', 'download_deleted', 'inquiry_deleted', 'testimonial_deleted', 'repair_deleted' => [
                'label' => strtoupper(str_replace('_', ' ', $this->action)),
                'classes' => 'bg-red-500/15 border-red-500/35 text-red-400',
            ],
            'stock_updated', 'product_created', 'product_updated', 'product_duplicated', 'bulk_import_completed',
            'repair_created', 'repair_updated', 'category_created', 'category_updated',
            'download_created', 'download_updated', 'inquiry_status_changed', 'inquiry_status_updated',
            'testimonial_moderated', 'testimonial_updated', 'business_hours_updated', 'company_settings_updated' => [
                'label' => strtoupper(str_replace('_', ' ', $this->action)),
                'classes' => 'bg-amber-500/15 border-amber-500/35 text-amber-400',
            ],
            default => [
                'label' => strtoupper(str_replace('_', ' ', $this->action)),
                'classes' => 'bg-slate-800 border-slate-700 text-slate-300',
            ],
        };
    }
}
