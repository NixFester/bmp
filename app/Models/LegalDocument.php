<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LegalDocument extends Model
{
    protected $fillable = [
        'title',
        'document_type',
        'description',
        'document_number',
        'file_path',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function fileUrl(): ?string
    {
        if (empty($this->file_path)) {
            return null;
        }

        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }

        if (Str::startsWith($this->file_path, ['images/', 'assets/'])) {
            return asset($this->file_path);
        }

        return route('media.show', ['path' => ltrim($this->file_path, '/')]);
    }
}
