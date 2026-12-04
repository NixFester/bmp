<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Gallery;
use App\Models\LegalDocument;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PublicHomeCache
{
    public const HOME_KEY = 'public_home_data';

    public const MODAL_CAMPAIGNS_KEY = 'donation_modal_campaigns';

    /**
     * Retrieve cached public home page data.
     *
     * @return array{publicPrograms: array<int, array<string, mixed>>, legalDocuments: array<int, array<string, mixed>>}
     */
    public static function getHomeData(): array
    {
        return Cache::remember(self::HOME_KEY, now()->addMinutes(10), function (): array {
            $campaigns = Campaign::with([
                'documentations' => function ($query): void {
                    $query->published()->ordered();
                },
                'donations' => function ($query): void {
                    $query->settled()
                        ->with('user')
                        ->orderByDesc('donated_at')
                        ->orderByDesc('created_at')
                        ->take(5);
                },
            ])
                ->withSum([
                    'donations' => function ($query): void {
                        $query->settled();
                    },
                ], 'amount')
                ->whereIn('status', ['Aktif', 'Berjalan'])
                ->orderByRaw("CASE category WHEN 'Pendidikan' THEN 1 WHEN 'Kesehatan' THEN 2 WHEN 'Sosial & Kemanusiaan' THEN 3 WHEN 'Lingkungan' THEN 4 ELSE 5 END")
                ->take(4)
                ->get();

            $galleries = Gallery::latest()->take(12)->get();

            $publicPrograms = $campaigns->map(function (Campaign $campaign) use ($galleries): array {
                $meta = self::categoryMeta($campaign->category);
                $raised = (int) ($campaign->donations_sum_amount ?? 0);
                $target = max((int) ($campaign->nominal ?? 0), 1);
                $progress = min(100, (int) round(($raised / $target) * 100));

                $imageUrl = self::resolveCampaignImage($campaign->image, $meta['fallbackImg']);

                $docs = $campaign->documentations->map(function ($doc): array {
                    return [
                        'id' => 'doc-'.$doc->id,
                        'caption' => $doc->caption,
                        'date' => $doc->activity_date?->toIso8601String() ?? now()->toIso8601String(),
                        'imageUrl' => $doc->imageUrl(),
                        'imageAlt' => $doc->title,
                        'location' => $doc->location ?: 'Indonesia',
                    ];
                })->values();

                if ($docs->isEmpty()) {
                    $docs = $galleries->filter(function (Gallery $gallery) use ($meta): bool {
                        return str_contains(strtolower((string) $gallery->category), $meta['key']);
                    })->map(function (Gallery $gallery): array {
                        $url = Str::startsWith($gallery->image, '/')
                            ? asset(ltrim($gallery->image, '/'))
                            : asset($gallery->image);

                        return [
                            'id' => 'gal-'.$gallery->id,
                            'caption' => $gallery->title.($gallery->description ? ' — '.Str::limit($gallery->description, 80) : ''),
                            'date' => optional($gallery->created_at)->toIso8601String() ?? now()->toIso8601String(),
                            'imageUrl' => $url,
                            'imageAlt' => $gallery->title,
                            'location' => 'Indonesia',
                        ];
                    })->values();
                }

                if ($docs->isEmpty()) {
                    $docs = collect([[
                        'id' => $campaign->id.'-cover',
                        'caption' => 'Dokumentasi utama kegiatan program '.$campaign->name.'.',
                        'date' => optional($campaign->updated_at ?? $campaign->created_at)->toIso8601String() ?? now()->toIso8601String(),
                        'imageUrl' => $imageUrl,
                        'imageAlt' => $campaign->name,
                        'location' => $campaign->location ?: 'Indonesia',
                    ]]);
                }

                $donors = $campaign->donations->take(5)->map(function ($donation): array {
                    return [
                        'id' => (string) $donation->id,
                        'name' => $donation->donor_name ?: ($donation->user->name ?? 'Hamba Allah'),
                        'amount' => (int) $donation->amount,
                        'date' => optional($donation->donated_at ?? $donation->created_at)->toIso8601String() ?? now()->toIso8601String(),
                    ];
                })->values()->all();

                return [
                    'id' => (string) $campaign->id,
                    'title' => $campaign->name,
                    'badge' => $campaign->label ?: 'Program Utama',
                    'category' => $meta['key'],
                    'categoryLabel' => $campaign->category ?: $meta['label'],
                    'shortDesc' => $meta['desc'],
                    'description' => $campaign->description ?: $meta['desc'],
                    'imageUrl' => $imageUrl,
                    'raisedAmount' => $raised,
                    'targetAmount' => $target,
                    'progress' => $progress,
                    'documentation' => $docs->all(),
                    'donors' => $donors,
                ];
            })->values()->all();

            $legalDocuments = LegalDocument::published()
                ->ordered()
                ->get()
                ->map(function (LegalDocument $document): array {
                    $fileUrl = $document->fileUrl();

                    return [
                        'id' => (string) $document->id,
                        'title' => $document->title,
                        'documentType' => $document->document_type,
                        'description' => $document->description,
                        'documentNumber' => $document->document_number,
                        'badge' => 'Dokumen Resmi',
                        'status' => $fileUrl ? 'Pratinjau tersedia' : ($document->document_number ? 'No. '.$document->document_number : 'Ringkasan legal tersedia'),
                        'href' => $fileUrl ?: ($document->document_type === 'pub' ? route('laporan') : null),
                    ];
                })
                ->values()
                ->all();

            return [
                'publicPrograms' => $publicPrograms,
                'legalDocuments' => $legalDocuments,
            ];
        });
    }

    /**
     * Retrieve cached active campaigns for the shared donation modal.
     *
     * @return array<int, array{id: int, name: string, category: string}>
     */
    public static function getDonationModalCampaigns(): array
    {
        return Cache::remember(self::MODAL_CAMPAIGNS_KEY, now()->addMinutes(10), function (): array {
            return Campaign::whereIn('status', ['Aktif', 'Berjalan'])
                ->select(['id', 'name', 'category'])
                ->orderByDesc('created_at')
                ->get()
                ->map(function (Campaign $campaign): array {
                    return [
                        'id' => (int) $campaign->id,
                        'name' => $campaign->name,
                        'category' => $campaign->category ?? 'Sosial & Kemanusiaan',
                    ];
                })
                ->values()
                ->all();
        });
    }

    /**
     * Invalidate all cached public home and modal payloads.
     */
    public static function flush(): void
    {
        Cache::forget(self::HOME_KEY);
        Cache::forget(self::MODAL_CAMPAIGNS_KEY);
    }

    /**
     * Map raw campaign category strings to display metadata.
     *
     * @return array{key: string, label: string, desc: string, fallbackImg: string}
     */
    private static function categoryMeta(?string $rawCategory): array
    {
        $lower = strtolower((string) $rawCategory);

        if (str_contains($lower, 'kesehatan')) {
            return [
                'key' => 'kesehatan',
                'label' => 'Kesehatan',
                'desc' => 'Layanan terapi laser dan akses kesehatan tanpa biaya.',
                'fallbackImg' => asset('assets/program-kesehatan.png'),
            ];
        }

        if (str_contains($lower, 'pendidikan')) {
            return [
                'key' => 'pendidikan',
                'label' => 'Pendidikan',
                'desc' => 'Mendampingi guru, murid, dan sekolah di wilayah yang membutuhkan.',
                'fallbackImg' => asset('assets/program-pendidikan.png'),
            ];
        }

        if (str_contains($lower, 'lingkungan')) {
            return [
                'key' => 'lingkungan',
                'label' => 'Lingkungan',
                'desc' => 'Membuka akses air bersih untuk wilayah rawan kekeringan.',
                'fallbackImg' => asset('images/program-lingkungan.webp'),
            ];
        }

        return [
            'key' => 'sosial',
            'label' => 'Sosial & Kemanusiaan',
            'desc' => 'Takjil, dapur umum, dan bantuan tanggap bencana.',
            'fallbackImg' => asset('assets/program-sosial.jpeg'),
        ];
    }

    private static function resolveCampaignImage(?string $image, string $fallback): string
    {
        if (empty($image)) {
            return $fallback;
        }

        if (Str::startsWith($image, ['http://', 'https://', '/'])) {
            return $image;
        }

        if (Str::startsWith($image, ['images/', 'assets/'])) {
            return asset($image);
        }

        return route('media.show', ['path' => ltrim($image, '/')]);
    }
}
