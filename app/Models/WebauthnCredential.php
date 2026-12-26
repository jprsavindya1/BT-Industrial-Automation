<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebauthnCredential extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'credential_id',
        'credential_id_hash',
        'public_key',
        'sign_count',
        'aaguid',
        'attestation_format',
        'user_agent',
        'last_used_at',
    ];

    protected $hidden = [
        'public_key',
        'credential_id_hash',
    ];

    protected function casts(): array
    {
        return [
            'sign_count' => 'integer',
            'last_used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function hashCredentialId(string $credentialIdBase64Url): string
    {
        return hash('sha256', $credentialIdBase64Url);
    }
}
