<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'category',
        'description',
        'media_type',
        'youtube_url',
    ];

    protected static function booted(): void
    {
        static::saved(function (): void {
            PublicHomeCache::flush();
        });

        static::deleted(function (): void {
            PublicHomeCache::flush();
        });
    }

    public function isVideo(): bool
    {
        return $this->media_type === 'video' || ! empty($this->youtube_url);
    }

    public static function extractYoutubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    public function youtubeId(): ?string
    {
        return self::extractYoutubeId($this->youtube_url);
    }

    public function youtubeEmbedUrl(): ?string
    {
        $videoId = $this->youtubeId();

        if (! $videoId) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$videoId.'?rel=0';
    }

    public function thumbnailUrl(): string
    {
        if (! empty($this->image)) {
            if (Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }

            if (Str::startsWith($this->image, ['/images/', '/assets/', 'images/', 'assets/'])) {
                return asset(ltrim($this->image, '/'));
            }

            if (Str::startsWith($this->image, '/')) {
                return asset(ltrim($this->image, '/'));
            }

            return route('media.show', ['path' => ltrim($this->image, '/')]);
        }

        $videoId = $this->youtubeId();
        if ($videoId) {
            return 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg';
        }

        return asset('assets/program-sosial.jpeg');
    }
}
