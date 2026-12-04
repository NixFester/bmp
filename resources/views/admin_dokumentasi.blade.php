<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Lapangan — Control Center BMP</title>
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
                    <p class="text-[11px] text-[#62758a]">Dokumentasi Lapangan Program</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">← Control Center</a>
                <a href="{{ route('admin.legalitas') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">Legalitas</a>
                <a href="{{ route('admin.penyaluran') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">Penyaluran</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1440px] px-5 py-8 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-[#16a34a]/20 bg-[#16a34a]/10 px-5 py-3 text-xs font-bold text-[#16813d]">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[420px_1fr]">
            <section class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm h-fit">
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Unggah Foto Lapangan</p>
                <h1 class="mt-2 font-display text-xl font-extrabold">Dokumentasi Baru</h1>
                <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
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
                        <label class="mb-1 block text-xs font-bold">Judul Kegiatan</label>
                        <input type="text" name="title" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Tanggal Kegiatan</label>
                            <input type="date" name="activity_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold">Status</label>
                            <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Lokasi</label>
                        <input type="text" name="location" placeholder="Contoh: Jawa Tengah" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Keterangan Foto</label>
                        <textarea name="caption" rows="3" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Foto Lapangan (JPG/PNG/WEBP, maks 4MB)</label>
                        <input type="file" name="image" required accept="image/*" class="w-full text-xs text-[#62758a]" />
                    </div>
                    @if($errors->any())
                        <p class="text-xs font-semibold text-[#d62828]">{{ $errors->first() }}</p>
                    @endif
                    <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                        Simpan Dokumentasi
                    </button>
                </form>
            </section>

            <section class="space-y-4">
                <h2 class="font-display text-xl font-extrabold">Dokumentasi Lapangan Tersimpan</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse($documentations as $doc)
                        <article class="overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white shadow-sm">
                            <div class="aspect-[4/3] bg-[#eae4da]">
                                <img src="{{ $doc->imageUrl() }}" alt="{{ $doc->title }}" class="h-full w-full object-cover" />
                            </div>
                            <div class="p-4">
                                <p class="text-[10px] font-bold uppercase text-[#d62828]">{{ $doc->campaign?->name ?? 'Program' }}</p>
                                <h3 class="mt-1 font-display text-sm font-extrabold">{{ $doc->title }}</h3>
                                <p class="mt-1 text-xs text-[#62758a]">{{ $doc->caption }}</p>
                                <div class="mt-3 flex items-center justify-between border-t border-[#12355b]/10 pt-3 text-[11px] text-[#8192a3]">
                                    <span>{{ $doc->activity_date?->format('d M Y') }} · {{ $doc->location ?: 'Indonesia' }}</span>
                                    <form action="{{ route('admin.dokumentasi.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-bold text-[#d62828] hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-[#12355b]/10 bg-white p-8 text-center text-xs text-[#62758a]">
                            Belum ada dokumentasi lapangan.
                        </div>
                    @endforelse
                </div>
                <div class="pt-2">{{ $documentations->links() }}</div>
            </section>
        </div>
    </main>
</body>
</html>
