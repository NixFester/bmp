<?php

namespace App\Models;

use App\Services\PublicHomeCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'nominal',
        'rfm_score',
        'status',
        'category',
        'image',
        'description',
        'label',
        'slug',
        'volunteer_target',
        'activity_date',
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

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function volunteers(): HasMany
    {
        return $this->hasMany(Volunteer::class);
    }

    public function documentations(): HasMany
    {
        return $this->hasMany(ProgramDocumentation::class);
    }

    public function distributionReports(): HasMany
    {
        return $this->hasMany(DistributionReport::class);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, ['assets/', 'images/'])) {
            return asset($this->image);
        }

        return route('media.show', ['path' => ltrim($this->image, '/')]);
    }
}
