<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyaluran — Control Center BMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    spacing: { 18: '4.5rem' },
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Plus Jakarta Sans', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#f5f6f8] text-[#12355b] antialiased">
    <header class="sticky top-0 z-30 border-b border-[#12355b]/10 bg-white/[0.95] backdrop-blur">
        <div class="mx-auto flex h-18 max-w-[1440px] items-center justify-between gap-4 px-5 lg:px-8">
            <div class="flex items-center gap-5">
                <a href="{{ route('admin') }}">
                    <img alt="Bakti Merah Putih" class="h-10 w-auto" src="{{ asset('assets/logo-bmp.png') }}" />
                </a>
                <span class="hidden h-6 w-px bg-[#12355b]/15 sm:block"></span>
                <div class="hidden sm:block">
                    <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#d62828]">Control Center</p>
                    <p class="text-[11px] text-[#62758a]">Laporan Penyaluran Program</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">← Control Center</a>
                <a href="{{ route('admin.legalitas') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">Legalitas</a>
                <a href="{{ route('admin.dokumentasi') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">Dokumentasi</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1440px] px-5 py-8 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-[#16a34a]/20 bg-[#16a34a]/10 px-5 py-3 text-xs font-bold text-[#16813d]">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[440px_1fr]">
            <section class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm h-fit">
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Terbitkan Laporan</p>
                <h1 class="mt-2 font-display text-xl font-extrabold">Laporan Penyaluran Baru</h1>
                <form action="{{ route('admin.penyaluran.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-bold">Program Terkait</label>
                        <select name="campaign_id" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                            @foreach($campaigns as $camp)
                                <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Judul Laporan</label>
                        <input type="text" name="title" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Tanggal</label>
                            <input type="date" name="report_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Status</label>
                            <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Dana Disalurkan (Rp)</label>
                            <input type="number" name="distributed_amount" min="0" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Penerima Manfaat</label>
                            <input type="text" name="beneficiaries" required placeholder="145 pasien" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Lokasi</label>
                        <input type="text" name="location" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Ringkasan Penyaluran</label>
                        <textarea name="summary" rows="3" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Foto Dokumentasi</label>
                            <input type="file" name="documentation_image" accept="image/*" class="w-full text-[11px] text-[#62758a]" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Lampiran PDF</label>
                            <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full text-[11px] text-[#62758a]" />
                        </div>
                    </div>
                    @if($errors->any())
                        <p class="text-xs font-semibold text-[#d62828]">{{ $errors->first() }}</p>
                    @endif
                    <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                        Terbitkan Laporan
                    </button>
                </form>
            </section>

            <section class="space-y-4">
                <h2 class="font-display text-xl font-extrabold">Daftar Laporan Penyaluran</h2>
                @forelse($reports as $report)
                    <article class="rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-0.5 text-[10px] font-bold">{{ $report->campaign?->name ?? 'Program' }}</span>
                                    <span class="text-[11px] text-[#62758a]">{{ $report->report_date?->format('d M Y') }} · {{ $report->location }}</span>
                                </div>
                                <h3 class="mt-2 font-display text-base font-extrabold">{{ $report->title }}</h3>
                                <p class="mt-1 text-xs text-[#62758a]">{{ $report->summary }}</p>
                                <p class="mt-2 text-xs font-bold text-[#d62828]">
                                    Tersalurkan: Rp {{ number_format($report->distributed_amount, 0, ',', '.') }} · {{ $report->beneficiaries }}
                                </p>
                            </div>
                            <form action="{{ route('admin.penyaluran.destroy', $report) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-[#d62828]/20 bg-[#fff1f1] px-3 py-1.5 text-xs font-bold text-[#d62828] hover:bg-[#d62828] hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-[#12355b]/10 bg-white p-8 text-center text-xs text-[#62758a]">
                        Belum ada laporan penyaluran.
                    </div>
                @endforelse
                <div class="pt-2">{{ $reports->links() }}</div>
            </section>
        </div>
    </main>
</body>
</html>
