<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDistributionReportRequest;
use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\StoreLegalDocumentRequest;
use App\Http\Requests\StoreManualDonationRequest;
use App\Http\Requests\StoreProgramDocumentationRequest;
use App\Models\Article;
use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\LegalDocument;
use App\Models\ProgramDocumentation;
use App\Models\User;
use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Campaign::with('donations');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%');
            });
        }
        $campaigns = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $totalDonatur = User::where('is_admin', false)->count();
        $totalNominal = (int) Donation::settled()->sum('amount');
        $kegiatanAktif = Campaign::where('status', 'Aktif')->count();

        $allPrograms = Campaign::withSum(['donations' => function ($q): void {
            $q->settled();
        }], 'amount')->orderByDesc('created_at')->take(20)->get();
        $totalPrograms = Campaign::count();

        $donationsAll = Donation::with(['user', 'campaign'])
            ->orderByDesc('donated_at')
            ->orderByDesc('created_at')
            ->take(100)
            ->get();

        $settledTotal = (int) Donation::where('settlement_status', 'settled')->sum('amount');
        $settledCount = Donation::where('settlement_status', 'settled')->count();
        $unsettledTotal = (int) Donation::where('settlement_status', '!=', 'settled')->sum('amount');
        $unsettledCount = Donation::where('settlement_status', '!=', 'settled')->count();
        $reportCount = DistributionReport::count();

        $donorsList = User::where('is_admin', false)
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();

        $financeTransactions = $donationsAll->map(function (Donation $donation): array {
            $normalizedCategory = $this->normalizeCategoryKey($donation->campaign?->category);

            return [
                'id' => (string) $donation->id,
                'transactionId' => $donation->transaction_id ?: 'BMP-'.str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT),
                'donatedAt' => ($donation->donated_at ?? $donation->created_at)?->toIso8601String() ?? now()->toIso8601String(),
                'donorName' => $donation->donor_name ?: ($donation->user?->name ?? 'Hamba Allah'),
                'programTitle' => $donation->campaign?->name ?? 'Program Donasi',
                'category' => $normalizedCategory,
                'donationType' => $donation->donation_type ?: (in_array((int) $donation->amount, [20000, 50000, 100000], true) ? 'paket' : 'umum'),
                'paymentMethod' => (string) ($donation->payment_method ?: 'QRIS'),
                'amount' => (int) $donation->amount,
                'settlementStatus' => $donation->settlement_status === 'settled' ? 'settled' : 'unsettled',
                'hasProof' => $donation->hasPaymentProof(),
                'proofUrl' => $donation->paymentProofUrl(),
                'paymentReference' => $donation->payment_reference,
                'paymentConfirmedAt' => $donation->payment_confirmed_at?->toIso8601String(),
            ];
        })->values()->all();

        return view('admin', compact(
            'campaigns',
            'totalDonatur',
            'totalNominal',
            'kegiatanAktif',
            'allPrograms',
            'totalPrograms',
            'settledTotal',
            'settledCount',
            'unsettledTotal',
            'unsettledCount',
            'reportCount',
            'donorsList',
            'financeTransactions'
        ));
    }

    public function kegiatan(Request $request): View
    {
        $query = Campaign::withSum(['donations' => function ($q): void {
            $q->settled();
        }], 'amount')->withCount('volunteers');

        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%')
                    ->orWhere('category', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        $campaigns = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $categories = Campaign::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin_kegiatan', compact('campaigns', 'categories'));
    }

    public function showKegiatan($id): View
    {
        $campaign = Campaign::with('volunteers')
            ->withSum(['donations' => function ($q): void {
                $q->settled();
            }], 'amount')
            ->findOrFail($id);

        return view('admin_kegiatan_detail', compact('campaign'));
    }

    public function storeKegiatan(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'rfm_score' => 'required|string|max:10',
            'status' => 'required|string|in:Aktif,Berjalan,Selesai',
            'category' => 'nullable|string|max:255',
            'volunteer_target' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'activity_date' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->compressToWebp($request->file('image'), 'campaigns', false);
        }

        Campaign::create($validated);

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function updateKegiatan(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'rfm_score' => 'required|string|max:10',
            'status' => 'required|string|in:Aktif,Berjalan,Selesai',
            'category' => 'nullable|string|max:255',
            'volunteer_target' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'activity_date' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            if ($campaign->image) {
                Storage::disk('public')->delete($campaign->image);
            }
            $validated['image'] = $this->compressToWebp($request->file('image'), 'campaigns', false);
        }

        $campaign->update($validated);

        return redirect()->back()->with('success', 'Kegiatan berhasil diperbarui!');
    }

    public function destroyKegiatan($id)
    {
        $campaign = Campaign::findOrFail($id);
        if ($campaign->image) {
            Storage::disk('public')->delete($campaign->image);
        }
        $campaign->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus!');
    }

    public function donatur(Request $request): View
    {
        $query = User::where('is_admin', false)
            ->withSum(['donations' => function ($q): void {
                $q->settled();
            }], 'amount')
            ->withCount(['donations' => function ($q): void {
                $q->settled();
            }]);

        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->string('verification_status'));
        }

        $donors = $query->orderByRaw("CASE WHEN verification_status = 'pending' AND verification_requested_at IS NOT NULL THEN 0 WHEN verification_status = 'pending' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();
        $totalDonors = User::where('is_admin', false)->count();
        $verifiedCount = User::where('is_admin', false)->where('verification_status', 'verified')->count();
        $pendingCount = User::where('is_admin', false)->where('verification_status', 'pending')->count();
        $pendingRequestsCount = User::where('is_admin', false)
            ->where('verification_status', 'pending')
            ->whereNotNull('verification_requested_at')
            ->count();

        return view('admin_donatur', compact('donors', 'totalDonors', 'verifiedCount', 'pendingCount', 'pendingRequestsCount'));
    }

    public function transaksi(Request $request): View
    {
        $query = Donation::with(['user', 'campaign']);

        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('transaction_id', 'like', '%'.$search.'%')
                    ->orWhere('donor_name', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($uq) use ($search): void {
                        $uq->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('campaign', function ($cq) use ($search): void {
                        $cq->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('status') && in_array($request->status, ['settled', 'unsettled'], true)) {
            if ($request->status === 'settled') {
                $query->where('settlement_status', 'settled');
            } else {
                $query->where('settlement_status', '!=', 'settled');
            }
        }

        if ($request->filled('type') && in_array($request->type, ['umum', 'paket'], true)) {
            $query->where('donation_type', $request->type);
        }

        $donations = $query->orderByDesc('donated_at')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);
        $donorsList = User::where('is_admin', false)
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();

        $settledTotal = (int) Donation::where('settlement_status', 'settled')->sum('amount');
        $settledCount = Donation::where('settlement_status', 'settled')->count();
        $unsettledTotal = (int) Donation::where('settlement_status', '!=', 'settled')->sum('amount');
        $unsettledCount = Donation::where('settlement_status', '!=', 'settled')->count();

        return view('admin_transaksi', compact(
            'donations',
            'campaigns',
            'donorsList',
            'settledTotal',
            'settledCount',
            'unsettledTotal',
            'unsettledCount'
        ));
    }

    public function updateRelawan(Request $request, $id)
    {
        $volunteer = Volunteer::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:Menunggu,Diterima,Ditolak',
        ]);

        $volunteer->update($validated);

        return redirect()->back()->with('success', 'Status relawan berhasil diperbarui!');
    }

    public function destroyRelawan($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->delete();

        return redirect()->back()->with('success', 'Data relawan berhasil dihapus!');
    }

    public function galeri(Request $request): View
    {
        $query = Gallery::query();
        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('category', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }
        $galleries = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin_galeri', compact('galleries'));
    }

    public function storeGaleri(Request $request): RedirectResponse
    {
        $mediaType = (string) $request->input('media_type', 'photo');

        $rules = [
            'media_type' => ['required', 'in:photo,video'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];

        if ($mediaType === 'video') {
            $rules['youtube_url'] = [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! Gallery::extractYoutubeId(is_string($value) ? $value : null)) {
                        $fail('URL YouTube tidak valid. Gunakan tautan youtube.com/watch?v=..., youtu.be/..., atau youtube.com/shorts/...');
                    }
                },
            ];
            $rules['image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
        } else {
            $rules['youtube_url'] = ['nullable', 'url', 'max:500'];
            $rules['image'] = ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
        }

        $validated = $request->validate($rules);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.Str::random(6).'.'.$request->image->extension();
            $request->image->move(public_path('images/gallery'), $imageName);
            $imagePath = '/images/gallery/'.$imageName;
        } elseif ($mediaType === 'video') {
            $videoId = Gallery::extractYoutubeId($validated['youtube_url']);
            $imagePath = $videoId ? 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg' : null;
        }

        Gallery::create([
            'image' => $imagePath,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'media_type' => $mediaType,
            'youtube_url' => $mediaType === 'video' ? $validated['youtube_url'] : null,
        ]);

        return redirect()->back()->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function updateGaleri(Request $request, $id): RedirectResponse
    {
        $gallery = Gallery::findOrFail($id);
        $mediaType = (string) $request->input('media_type', $gallery->media_type ?: 'photo');

        $rules = [
            'media_type' => ['required', 'in:photo,video'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        if ($mediaType === 'video') {
            $rules['youtube_url'] = [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! Gallery::extractYoutubeId(is_string($value) ? $value : null)) {
                        $fail('URL YouTube tidak valid. Gunakan tautan youtube.com/watch?v=..., youtu.be/..., atau youtube.com/shorts/...');
                    }
                },
            ];
        } else {
            $rules['youtube_url'] = ['nullable', 'url', 'max:500'];
        }

        $validated = $request->validate($rules);

        $imagePath = $gallery->image;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.Str::random(6).'.'.$request->image->extension();
            $request->image->move(public_path('images/gallery'), $imageName);

            if ($gallery->image && Str::startsWith($gallery->image, '/images/gallery/') && file_exists(public_path($gallery->image))) {
                @unlink(public_path($gallery->image));
            }

            $imagePath = '/images/gallery/'.$imageName;
        } elseif ($mediaType === 'video' && (empty($imagePath) || Str::startsWith((string) $imagePath, 'https://i.ytimg.com/'))) {
            $videoId = Gallery::extractYoutubeId($validated['youtube_url']);
            $imagePath = $videoId ? 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg' : $imagePath;
        }

        $gallery->update([
            'image' => $imagePath,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'media_type' => $mediaType,
            'youtube_url' => $mediaType === 'video' ? $validated['youtube_url'] : null,
        ]);

        return redirect()->back()->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroyGaleri($id): RedirectResponse
    {
        $gallery = Gallery::findOrFail($id);
        if ($gallery->image && Str::startsWith($gallery->image, '/images/gallery/') && file_exists(public_path($gallery->image))) {
            @unlink(public_path($gallery->image));
        }
        $gallery->delete();

        return redirect()->back()->with('success', 'Galeri berhasil dihapus!');
    }

    public function artikel(Request $request): View
    {
        $query = Article::query();
        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('content', 'like', '%'.$search.'%');
            });
        }
        if ($request->filled('status') && in_array($request->status, ['published', 'draft'], true)) {
            $query->where('status', $request->status);
        }
        $articles = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin_artikel', compact('articles'));
    }

    public function storeArtikel(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|string|in:draft,published',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.time();

        if ($request->hasFile('image')) {
            $validated['image'] = $this->compressToWebp($request->file('image'), 'uploads/artikel', true);
        }

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        Article::create($validated);

        return redirect()->back()->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function updateArtikel(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|string|in:draft,published',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->title !== $article->title) {
            $validated['slug'] = Str::slug($validated['title']).'-'.time();
        }

        if ($request->hasFile('image')) {
            if ($article->image && file_exists(public_path($article->image))) {
                @unlink(public_path($article->image));
            }
            $validated['image'] = $this->compressToWebp($request->file('image'), 'uploads/artikel', true);
        }

        if ($validated['status'] === 'published' && ! $article->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

        $article->update($validated);

        return redirect()->back()->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroyArtikel($id)
    {
        $article = Article::findOrFail($id);
        if ($article->image && file_exists(public_path($article->image))) {
            @unlink(public_path($article->image));
        }
        $article->delete();

        return redirect()->back()->with('success', 'Artikel berhasil dihapus!');
    }

    public function laporan(Request $request): View
    {
        $year = (int) $request->query('year', (int) date('Y'));
        if ($year < 2020 || $year > ((int) date('Y') + 1)) {
            $year = (int) date('Y');
        }

        $totalDonations = Donation::settled()
            ->whereYear('created_at', $year)
            ->count();

        $totalNominal = (int) Donation::settled()
            ->whereYear('created_at', $year)
            ->sum('amount');

        $totalDistributed = (int) DistributionReport::whereYear('report_date', $year)
            ->sum('distributed_amount');

        $totalVolunteers = Volunteer::whereYear('created_at', $year)->count();
        $totalCampaigns = Campaign::whereYear('created_at', $year)->count();

        $monthlyDonations = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyDonations[] = (int) Donation::settled()
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $i)
                ->sum('amount');
        }

        $topCampaigns = Campaign::withSum(['donations' => function ($q) use ($year): void {
            $q->settled()->whereYear('created_at', $year);
        }], 'amount')
            ->orderByDesc('donations_sum_amount')
            ->take(6)
            ->get();

        return view('admin_laporan', compact(
            'year',
            'totalDonations',
            'totalNominal',
            'totalDistributed',
            'totalVolunteers',
            'totalCampaigns',
            'monthlyDonations',
            'topCampaigns'
        ));
    }

    private function compressToWebp($file, $diskPath, $isPublic = false)
    {
        $filename = time().'_'.pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).'.webp';
        $data = @file_get_contents($file->getRealPath());
        $image = @imagecreatefromstring($data);

        if ($image) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);

            if ($isPublic) {
                $dir = public_path($diskPath);
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                imagewebp($image, $dir.'/'.$filename, 80);
                imagedestroy($image);

                return '/'.$diskPath.'/'.$filename;
            } else {
                $fullPath = storage_path('app/public/'.$diskPath.'/'.$filename);
                $dir = dirname($fullPath);
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                imagewebp($image, $fullPath, 80);
                imagedestroy($image);

                return $diskPath.'/'.$filename;
            }
        }

        // Fallback if not an image
        if ($isPublic) {
            $file->move(public_path($diskPath), $file->getClientOriginalName());

            return '/'.$diskPath.'/'.$file->getClientOriginalName();
        } else {
            return $file->store($diskPath, 'public');
        }
    }

    public function storeTransaksi(StoreManualDonationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $donation = DB::transaction(function () use ($validated): Donation {
            $isSettled = $validated['settlement_status'] === 'settled';
            $transactionId = 'BMP-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            $receiptNumber = 'KWT-'.now()->format('Ym').'-'.strtoupper(Str::random(5));

            $donation = Donation::create([
                'transaction_id' => $transactionId,
                'receipt_number' => $receiptNumber,
                'user_id' => $validated['user_id'] ?? null,
                'donor_name' => $validated['donor_name'],
                'campaign_id' => (int) $validated['campaign_id'],
                'amount' => (int) $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'donation_type' => $validated['donation_type'],
                'status' => $isSettled ? 'Berhasil' : 'Menunggu',
                'settlement_status' => $validated['settlement_status'],
                'donated_at' => $validated['donated_at'] ?? now(),
            ]);

            if ($isSettled && ! empty($validated['user_id'])) {
                User::where('id', $validated['user_id'])->increment('total_donation', (int) $validated['amount']);
            }

            return $donation;
        });

        return back()->with('success', 'Donasi '.$donation->transaction_id.' berhasil dicatat.');
    }

    public function updateTransaksiSettlement(Request $request, Donation $donation): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'settlement_status' => ['nullable', 'in:settled,unsettled'],
        ]);

        $nextSettlement = $validated['settlement_status']
            ?? ($donation->settlement_status === 'settled' ? 'unsettled' : 'settled');

        DB::transaction(function () use ($request, $donation, $nextSettlement): void {
            $wasSettled = $donation->settlement_status === 'settled';
            $willBeSettled = $nextSettlement === 'settled';

            $donation->update([
                'settlement_status' => $nextSettlement,
                'status' => $willBeSettled ? 'Berhasil' : 'Menunggu',
                'verified_at' => $willBeSettled ? now() : null,
                'verified_by' => $willBeSettled ? $request->user()?->id : null,
            ]);

            if ($donation->user_id && $wasSettled !== $willBeSettled) {
                if ($willBeSettled) {
                    User::where('id', $donation->user_id)->increment('total_donation', (int) $donation->amount);
                } else {
                    User::where('id', $donation->user_id)
                        ->where('total_donation', '>=', (int) $donation->amount)
                        ->decrement('total_donation', (int) $donation->amount);
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $donation->id,
                'settlement_status' => $donation->settlement_status,
                'status' => $donation->status,
            ]);
        }

        return back()->with('success', 'Status settlement transaksi '.($donation->transaction_id ?? $donation->id).' diperbarui.');
    }

    public function exportFinancialReport(Request $request): Response|StreamedResponse
    {
        $validated = $request->validate([
            'format' => ['nullable', 'in:pdf,excel'],
            'period' => ['nullable', 'in:mingguan,bulanan,semua'],
            'status' => ['nullable', 'in:all,settled,unsettled'],
            'category' => ['nullable', 'string', 'max:50'],
            'type' => ['nullable', 'in:all,umum,paket'],
        ]);

        $format = $validated['format'] ?? 'pdf';
        $period = $validated['period'] ?? 'bulanan';
        $statusFilter = $validated['status'] ?? 'all';
        $categoryFilter = $validated['category'] ?? 'all';
        $typeFilter = $validated['type'] ?? 'all';

        $query = Donation::with(['user', 'campaign'])
            ->orderByDesc('donated_at')
            ->orderByDesc('created_at');

        if ($period === 'mingguan') {
            $query->where('donated_at', '>=', now()->subDays(7));
        } elseif ($period === 'bulanan') {
            $query->where('donated_at', '>=', now()->subMonth());
        }

        if ($statusFilter !== 'all') {
            $query->where('settlement_status', $statusFilter);
        }

        if ($typeFilter !== 'all') {
            $query->where('donation_type', $typeFilter);
        }

        $rows = $query->get();

        if ($rows->isEmpty() && $period !== 'semua') {
            $fallbackQuery = Donation::with(['user', 'campaign'])
                ->orderByDesc('donated_at')
                ->orderByDesc('created_at');

            if ($statusFilter !== 'all') {
                $fallbackQuery->where('settlement_status', $statusFilter);
            }
            if ($typeFilter !== 'all') {
                $fallbackQuery->where('donation_type', $typeFilter);
            }
            $rows = $fallbackQuery->get();
        }

        if ($categoryFilter !== 'all') {
            $rows = $rows->filter(function (Donation $donation) use ($categoryFilter): bool {
                return $this->normalizeCategoryKey($donation->campaign?->category) === $categoryFilter;
            })->values();
        }

        if ($format === 'excel') {
            $filename = 'laporan-donasi-'.$period.'-'.now()->format('Ymd').'.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ];

            return response()->streamDownload(function () use ($rows): void {
                $handle = fopen('php://output', 'w');
                fwrite($handle, "\xEF\xBB\xBF");
                fputcsv($handle, [
                    'ID Transaksi',
                    'Tanggal',
                    'Donatur',
                    'Program',
                    'Kategori',
                    'Jenis Donasi',
                    'Status Settlement',
                    'Metode Pembayaran',
                    'Nominal (Rp)',
                ]);

                foreach ($rows as $item) {
                    fputcsv($handle, [
                        $this->sanitizeCsvCell($item->transaction_id ?: 'BMP-'.str_pad((string) $item->id, 5, '0', STR_PAD_LEFT)),
                        ($item->donated_at ?? $item->created_at)?->format('Y-m-d H:i') ?? '',
                        $this->sanitizeCsvCell($item->donor_name ?: ($item->user?->name ?? 'Hamba Allah')),
                        $this->sanitizeCsvCell($item->campaign?->name ?? 'Program Donasi'),
                        $this->sanitizeCsvCell($item->campaign?->category ?? 'Umum'),
                        $item->donation_type === 'paket' ? 'Paket' : 'Umum',
                        $item->settlement_status === 'settled' ? 'Settled' : 'Unsettled',
                        $this->sanitizeCsvCell($item->payment_method ?? 'QRIS'),
                        (int) $item->amount,
                    ]);
                }

                fclose($handle);
            }, $filename, $headers);
        }

        $totalAmount = (int) $rows->sum('amount');
        $settledAmount = (int) $rows->where('settlement_status', 'settled')->sum('amount');
        $unsettledAmount = $totalAmount - $settledAmount;

        $pdf = Pdf::loadView('pdf.financial_report', [
            'rows' => $rows,
            'period' => $period,
            'totalAmount' => $totalAmount,
            'settledAmount' => $settledAmount,
            'unsettledAmount' => $unsettledAmount,
        ]);

        return $pdf->download('laporan-donasi-'.$period.'-'.now()->format('Ymd').'.pdf');
    }

    public function storeDonatur(StoreDonorRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'verification_status' => $validated['verification_status'],
            'notes' => $validated['notes'] ?? null,
            'password' => Hash::make(Str::random(24)),
        ]);
        $user->is_admin = false;
        $user->save();

        return back()->with('success', 'Donatur '.$user->name.' berhasil ditambahkan.');
    }

    public function updateDonatur(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);

        $validated = $request->validate([
            'verification_status' => ['required', 'in:pending,verified,rejected,suspended'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'verification_note' => ['sometimes', 'nullable', 'string', 'max:500'],
        ]);

        $updates = [
            'verification_status' => $validated['verification_status'],
        ];

        if (array_key_exists('phone', $validated)) {
            $updates['phone'] = $validated['phone'];
        }
        if (array_key_exists('notes', $validated)) {
            $updates['notes'] = $validated['notes'];
        }
        if (array_key_exists('verification_note', $validated)) {
            $updates['verification_note'] = $validated['verification_note'];
        }

        if ($validated['verification_status'] === 'verified') {
            $updates['verified_at'] = now();
            $user->email_verified_at = $user->email_verified_at ?? now();
        } else {
            $updates['verified_at'] = null;
        }

        $user->fill($updates);
        $user->save();

        return back()->with('success', 'Status verifikasi & data donatur berhasil diperbarui.');
    }

    public function legalitas(): View
    {
        $documents = LegalDocument::ordered()->get();

        return view('admin_legalitas', compact('documents'));
    }

    public function storeLegalitas(StoreLegalDocumentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('legal-documents', 'public');
        }
        unset($validated['file']);
        $validated['sort_order'] = $validated['sort_order'] ?? (LegalDocument::max('sort_order') + 1);

        LegalDocument::create($validated);

        return back()->with('success', 'Dokumen legalitas berhasil ditambahkan.');
    }

    public function updateLegalitas(StoreLegalDocumentRequest $request, LegalDocument $legalDocument): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('file')) {
            if ($legalDocument->file_path) {
                Storage::disk('public')->delete($legalDocument->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('legal-documents', 'public');
        }
        unset($validated['file']);

        $legalDocument->update($validated);

        return back()->with('success', 'Dokumen legalitas berhasil diperbarui.');
    }

    public function destroyLegalitas(LegalDocument $legalDocument): RedirectResponse
    {
        if ($legalDocument->file_path) {
            Storage::disk('public')->delete($legalDocument->file_path);
        }
        $legalDocument->delete();

        return back()->with('success', 'Dokumen legalitas berhasil dihapus.');
    }

    public function dokumentasi(): View
    {
        $documentations = ProgramDocumentation::with('campaign')->ordered()->paginate(20);
        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);

        return view('admin_dokumentasi', compact('documentations', 'campaigns'));
    }

    public function storeDokumentasi(StoreProgramDocumentationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image_path'] = $request->file('image')->store('program-documentations', 'public');
        unset($validated['image']);
        $validated['sort_order'] = $validated['sort_order'] ?? (ProgramDocumentation::max('sort_order') + 1);

        ProgramDocumentation::create($validated);

        return back()->with('success', 'Dokumentasi lapangan berhasil diunggah.');
    }

    public function destroyDokumentasi(ProgramDocumentation $documentation): RedirectResponse
    {
        if ($documentation->image_path && ! Str::startsWith($documentation->image_path, ['images/', 'assets/'])) {
            Storage::disk('public')->delete($documentation->image_path);
        }
        $documentation->delete();

        return back()->with('success', 'Dokumentasi lapangan berhasil dihapus.');
    }

    public function penyaluran(): View
    {
        $reports = DistributionReport::with('campaign')->orderByDesc('report_date')->paginate(20);
        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);

        return view('admin_penyaluran', compact('reports', 'campaigns'));
    }

    public function storePenyaluran(StoreDistributionReportRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('documentation_image')) {
            $validated['documentation_image'] = $request->file('documentation_image')->store('distribution-reports', 'public');
        }
        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('distribution-reports', 'public');
        }
        unset($validated['attachment']);

        DistributionReport::create($validated);

        return back()->with('success', 'Laporan penyaluran berhasil diterbitkan.');
    }

    public function destroyPenyaluran(DistributionReport $report): RedirectResponse
    {
        if ($report->documentation_image) {
            Storage::disk('public')->delete($report->documentation_image);
        }
        if ($report->attachment_path) {
            Storage::disk('public')->delete($report->attachment_path);
        }
        $report->delete();

        return back()->with('success', 'Laporan penyaluran berhasil dihapus.');
    }

    private function normalizeCategoryKey(?string $rawCategory): string
    {
        $lower = strtolower((string) ($rawCategory ?? 'lainnya'));

        return match (true) {
            str_contains($lower, 'kesehatan') => 'kesehatan',
            str_contains($lower, 'pendidikan') => 'pendidikan',
            str_contains($lower, 'sosial') => 'sosial',
            str_contains($lower, 'lingkungan') => 'lingkungan',
            str_contains($lower, 'ibadah') => 'ibadah',
            default => $lower !== '' ? $lower : 'lainnya',
        };
    }

    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
