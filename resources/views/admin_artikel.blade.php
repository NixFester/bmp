@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('eyebrow', 'Konten Publik')
@section('heading', 'Kelola Artikel & Berita')

@section('header-actions')
    <button
        type="button"
        onclick="openAdminModal('modal-add-artikel')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Tambah Artikel
    </button>
@endsection

@section('content')
    <!-- Search & Status Filter -->
    <section class="rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.artikel') }}" method="GET" class="grid gap-3 md:grid-cols-[1.5fr_200px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul atau konten artikel..."
                class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs outline-none transition focus:border-[#d62828] focus:bg-white"
            />
            <select
                name="status"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasi</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                    Filter
                </button>
                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('admin.artikel') }}" class="rounded-xl border border-[#12355b]/15 px-3.5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Articles Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="border-b border-[#12355b]/10 px-6 py-5">
            <h2 class="font-display text-lg font-extrabold">Daftar Artikel</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Menampilkan {{ $articles->count() }} dari {{ $articles->total() }} artikel.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold w-14">No</th>
                        <th class="px-5 py-3.5 font-bold">Thumbnail</th>
                        <th class="px-5 py-3.5 font-bold">Judul &amp; Cuplikan</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold">Tanggal</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($articles as $index => $article)
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4 font-bold text-[#62758a]">
                                {{ ($articles->firstItem() ?? 1) + $index }}
                            </td>
                            <td class="px-5 py-4">
                                @if($article->image)
                                    <img src="{{ asset(ltrim($article->image, '/')) }}" alt="{{ $article->title }}" class="h-12 w-16 rounded-xl border border-[#12355b]/10 object-cover" />
                                @else
                                    <div class="grid h-12 w-16 place-items-center rounded-xl border border-[#12355b]/10 bg-[#f5f6f8] text-[#8192a3]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="max-w-md px-5 py-4">
                                <p class="font-bold text-[#12355b]">{{ Str::limit($article->title, 60) }}</p>
                                <p class="mt-0.5 line-clamp-1 text-[11px] text-[#62758a]">{{ Str::limit(strip_tags($article->content), 80) }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if($article->status === 'published')
                                    <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Dipublikasi</span>
                                @else
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#62758a]">Draf</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-[#62758a]">
                                {{ $article->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        data-item="{{ json_encode(['id' => $article->id, 'title' => $article->title, 'content' => $article->content, 'status' => $article->status]) }}"
                                        onclick="editArtikel(JSON.parse(this.dataset.item))"
                                        class="rounded-lg border border-[#12355b]/15 px-3 py-1.5 text-[11px] font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.artikel.destroy', $article->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-[#d62828]/20 bg-[#fff1f1] px-3 py-1.5 text-[11px] font-bold text-[#d62828] transition hover:bg-[#d62828] hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Belum ada artikel yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="border-t border-[#12355b]/10 px-6 py-4">
                {{ $articles->links() }}
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <!-- Modal Tambah Artikel -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-artikel" onclick="closeAdminModal('modal-add-artikel')">
        <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Konten Publik</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Artikel Baru</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-artikel')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul Artikel</label>
                        <input type="text" name="title" required placeholder="Masukkan judul artikel" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Konten / Isi Artikel</label>
                        <textarea name="content" required rows="6" placeholder="Tuliskan isi artikel..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                            <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="draft">Draf (Simpan sementara)</option>
                                <option value="published">Publikasi (Langsung tampil)</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar Utama (Opsional, maks 2MB)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-xs text-[#62758a]" />
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-artikel')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Artikel -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-edit-artikel" onclick="closeAdminModal('modal-edit-artikel')">
        <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Perbarui Artikel</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Edit Artikel</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-edit-artikel')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form id="form-edit-artikel" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul Artikel</label>
                        <input id="edit_title" type="text" name="title" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Konten / Isi Artikel</label>
                        <textarea id="edit_content" name="content" required rows="6" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                            <select id="edit_status" name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="draft">Draf</option>
                                <option value="published">Publikasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Ganti Gambar (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-xs text-[#62758a]" />
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-edit-artikel')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        window.editArtikel = function (article) {
            document.getElementById('form-edit-artikel').action = '/admin/artikel/' + encodeURIComponent(article.id);
            document.getElementById('edit_title').value = article.title || '';
            document.getElementById('edit_content').value = article.content || '';
            document.getElementById('edit_status').value = article.status || 'draft';
            openAdminModal('modal-edit-artikel');
        };
    </script>
@endpush
