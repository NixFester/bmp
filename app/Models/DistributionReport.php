<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DistributionReport extends Model
{
    protected $fillable = [
        'campaign_id',
        'title',
        'summary',
        'distributed_amount',
        'beneficiaries',
        'location',
        'report_date',
        'documentation_image',
        'attachment_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'distributed_amount' => 'integer',
            'report_date' => 'date',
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

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function documentationUrl(): ?string
    {
        if (empty($this->documentation_image)) {
            return null;
        }

        if (Str::startsWith($this->documentation_image, ['http://', 'https://'])) {
            return $this->documentation_image;
        }

        if (Str::startsWith($this->documentation_image, ['images/', 'assets/'])) {
            return asset($this->documentation_image);
        }

        return route('media.show', ['path' => ltrim($this->documentation_image, '/')]);
    }

    public function attachmentUrl(): ?string
    {
        if (empty($this->attachment_path)) {
            return null;
        }

        if (Str::startsWith($this->attachment_path, ['http://', 'https://'])) {
            return $this->attachment_path;
        }

        return route('media.show', ['path' => ltrim($this->attachment_path, '/')]);
    }
}
