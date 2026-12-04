<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legalitas &amp; Transparansi — Control Center BMP</title>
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
                    <p class="text-[11px] text-[#62758a]">Legalitas &amp; Dokumen Resmi</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">← Control Center</a>
                <a href="{{ route('admin.dokumentasi') }}" class="rounded-xl border border-[#12355b]/10 px-4 py-2 text-xs font-bold text-[#12355b] hover:bg-[#f1eee8]">Dokumentasi</a>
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
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Tambah Dokumen</p>
                <h1 class="mt-2 font-display text-xl font-extrabold">Dokumen Legalitas Baru</h1>
                <form action="{{ route('admin.legalitas.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-bold">Judul Dokumen</label>
                        <input type="text" name="title" required placeholder="Contoh: Izin PUB Dinas Sosial" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold">Jenis</label>
                            <select name="document_type" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="akta">Akta Yayasan</option>
                                <option value="npwp">NPWP Yayasan</option>
                                <option value="nib">NIB</option>
                                <option value="pub">Izin PUB</option>
                            </select>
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
                        <label class="mb-1 block text-xs font-bold">Nomor Resmi (Opsional)</label>
                        <input type="text" name="document_number" placeholder="Kosongkan jika hanya ringkasan" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Deskripsi</label>
                        <textarea name="description" rows="3" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Unggah Pratinjau (PDF/Gambar, maks 4MB)</label>
                        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full text-xs text-[#62758a]" />
                    </div>
                    @if($errors->any())
                        <p class="text-xs font-semibold text-[#d62828]">{{ $errors->first() }}</p>
                    @endif
                    <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                        Simpan Dokumen Legalitas
                    </button>
                </form>
            </section>

            <section class="space-y-4">
                <h2 class="font-display text-xl font-extrabold">Daftar Dokumen Legalitas ({{ $documents->count() }})</h2>
                @forelse($documents as $doc)
                    <article class="rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-0.5 text-[10px] font-bold uppercase">{{ $doc->document_type }}</span>
                                    <span class="rounded-full {{ $doc->status === 'published' ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-gray-100 text-gray-600' }} px-2.5 py-0.5 text-[10px] font-bold">{{ $doc->status }}</span>
                                </div>
                                <h3 class="mt-2 font-display text-base font-extrabold">{{ $doc->title }}</h3>
                                <p class="mt-1 text-xs text-[#62758a]">{{ $doc->description }}</p>
                                @if($doc->document_number)
                                    <p class="mt-2 text-xs font-bold text-[#12355b]">No. {{ $doc->document_number }}</p>
                                @endif
                                @if($doc->fileUrl())
                                    <a href="{{ $doc->fileUrl() }}" target="_blank" class="mt-2 inline-block text-xs font-bold text-[#d62828] hover:underline">Lihat Berkas →</a>
                                @endif
                            </div>
                            <form action="{{ route('admin.legalitas.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');">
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
                        Belum ada dokumen legalitas.
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</body>
</html>
