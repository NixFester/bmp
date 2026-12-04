@extends('layouts.admin')

@section('title', 'Dokumentasi Lapangan')
@section('eyebrow', 'Transparansi Lapangan')
@section('heading', 'Dokumentasi Lapangan Program')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[400px_1fr]">
        <!-- Upload Documentation Form -->
        <section class="h-fit rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Unggah Foto Lapangan</p>
            <h2 class="mt-1.5 font-display text-xl font-extrabold">Dokumentasi Baru</h2>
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
                    <input type="text" name="title" required placeholder="Contoh: Distribusi Sembako Tahap II" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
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
                <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                    Simpan Dokumentasi
                </button>
            </form>
        </section>

        <!-- Documentation Grid -->
        <section class="space-y-4">
            <h2 class="font-display text-lg font-extrabold">Dokumentasi Lapangan Tersimpan ({{ $documentations->total() }})</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @forelse($documentations as $doc)
                    <article class="overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white shadow-sm">
                        <div class="aspect-[4/3] bg-[#eae4da]">
                            <img src="{{ $doc->imageUrl() }}" alt="{{ $doc->title }}" class="h-full w-full object-cover" />
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-[10px] font-bold uppercase text-[#d62828]">{{ $doc->campaign?->name ?? 'Program' }}</p>
                                <span class="shrink-0 rounded-full {{ $doc->status === 'published' ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-gray-100 text-gray-600' }} px-2 py-0.5 text-[10px] font-bold">
                                    {{ $doc->status }}
                                </span>
                            </div>
                            <h3 class="mt-1 font-display text-sm font-extrabold">{{ $doc->title }}</h3>
                            <p class="mt-1 text-xs leading-5 text-[#62758a]">{{ $doc->caption }}</p>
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
            @if($documentations->hasPages())
                <div class="pt-2">{{ $documentations->links() }}</div>
            @endif
        </section>
    </div>
@endsection
