<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'email',
    'phone',
    'avatar_path',
    'password',
    'rfm_score',
    'total_donation',
    'google_id',
    'verification_status',
    'verification_document_path',
    'verification_note',
    'verification_requested_at',
    'verified_at',
    'preferred_payment_method',
    'notifications_enabled',
    'notes',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar_path',
        'password',
        'rfm_score',
        'total_donation',
        'google_id',
        'verification_status',
        'verification_document_path',
        'verification_note',
        'verification_requested_at',
        'verified_at',
        'preferred_payment_method',
        'notifications_enabled',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verification_requested_at' => 'datetime',
            'verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'notifications_enabled' => 'boolean',
            'total_donation' => 'integer',
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function avatarUrl(): ?string
    {
        if (empty($this->avatar_path)) {
            return null;
        }

        if (Str::startsWith($this->avatar_path, ['http://', 'https://', '/'])) {
            return $this->avatar_path;
        }

        if (Str::startsWith($this->avatar_path, ['assets/', 'images/'])) {
            return asset($this->avatar_path);
        }

        return route('media.show', ['path' => ltrim($this->avatar_path, '/')]);
    }

    public function verificationDocumentUrl(): ?string
    {
        if (empty($this->verification_document_path)) {
            return null;
        }

        return route('users.verification-document', $this);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: ['D'];
        $initials = strtoupper(substr($parts[0] ?? 'D', 0, 1) . substr($parts[1] ?? '', 0, 1));

        return $initials !== '' ? $initials : 'D';
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }
}
