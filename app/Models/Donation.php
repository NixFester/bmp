<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'transaction_id',
        'user_id',
        'donor_name',
        'campaign_id',
        'amount',
        'payment_method',
        'payment_proof_path',
        'payment_reference',
        'donation_type',
        'package_label',
        'status',
        'settlement_status',
        'receipt_number',
        'donated_at',
        'payment_confirmed_at',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'donated_at' => 'datetime',
            'payment_confirmed_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (): void {
            PublicHomeCache::flush();
        });

        static::deleted(function (): void {
            PublicHomeCache::flush();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeSettled(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->where('settlement_status', 'settled')
                ->orWhere('status', 'Berhasil');
        });
    }

    public function isSettled(): bool
    {
        return $this->settlement_status === 'settled' || $this->status === 'Berhasil';
    }

    public function hasPaymentProof(): bool
    {
        return ! empty($this->payment_proof_path);
    }

    public function paymentProofUrl(): ?string
    {
        if (! $this->hasPaymentProof()) {
            return null;
        }

        return route('donations.proof', $this);
    }
}
