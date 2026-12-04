<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProgramDocumentation extends Model
{
    protected $fillable = [
        'campaign_id',
        'title',
        'image_path',
        'caption',
        'activity_date',
        'location',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'sort_order' => 'integer',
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

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('activity_date');
    }

    public function imageUrl(): string
    {
        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        if (Str::startsWith($this->image_path, ['images/', 'assets/'])) {
            return asset($this->image_path);
        }

        return route('media.show', ['path' => ltrim($this->image_path, '/')]);
    }
}
