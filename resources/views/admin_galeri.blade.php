@extends('layouts.admin')

@section('title', 'Galeri Foto & Video')
@section('eyebrow', 'Konten Publik')
@section('heading', 'Kelola Galeri Foto & Video')

@section('header-actions')
    <button
        type="button"
        onclick="openAdminModal('modal-add-galeri')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Tambah Galeri
    </button>
@endsection

@section('content')
    <!-- Search Bar -->
    <section class="rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.galeri') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul, kategori, atau deskripsi galeri..."
                class="w-full flex-1 rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs outline-none transition focus:border-[#d62828] focus:bg-white"
            />
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                    Cari
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.galeri') }}" class="rounded-xl border border-[#12355b]/15 px-3.5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Gallery Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="border-b border-[#12355b]/10 px-6 py-5">
            <h2 class="font-display text-lg font-extrabold">Daftar Foto &amp; Video Galeri</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Menampilkan {{ $galleries->count() }} dari {{ $galleries->total() }} item galeri.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Pratinjau</th>
                        <th class="px-5 py-3.5 font-bold">Tipe</th>
                        <th class="px-5 py-3.5 font-bold">Judul &amp; Deskripsi</th>
                        <th class="px-5 py-3.5 font-bold">Kategori</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($galleries as $gallery)
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <div class="relative h-14 w-20 overflow-hidden rounded-xl border border-[#12355b]/10 bg-[#f1eee8]">
                                    <img src="{{ $gallery->thumbnailUrl() }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover" />
                                    @if($gallery->isVideo())
                                        <span class="absolute inset-0 grid place-items-center bg-black/35 text-white">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                @if($gallery->isVideo())
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#d62828]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#d62828]">
                                        Video YT
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#12355b]">
                                        Foto
                                    </span>
                                @endif
                            </td>
                            <td class="max-w-md px-5 py-4">
                                <p class="font-bold text-[#12355b]">{{ $gallery->title }}</p>
                                @if($gallery->description)
                                    <p class="mt-0.5 line-clamp-2 text-[11px] text-[#62758a]">{{ $gallery->description }}</p>
                                @endif
                                @if($gallery->isVideo() && $gallery->youtube_url)
                                    <a href="{{ $gallery->youtube_url }}" target="_blank" rel="noopener" class="mt-1 inline-block text-[10px] font-semibold text-[#d62828] hover:underline">
                                        {{ $gallery->youtube_url }}
                                    </a>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">
                                    {{ $gallery->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        onclick="openAdminModal('modal-edit-galeri-{{ $gallery->id }}')"
                                        class="rounded-lg border border-[#12355b]/15 px-3 py-1.5 text-[11px] font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.galeri.destroy', $gallery->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus galeri ini?');">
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
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Belum ada data galeri yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($galleries->hasPages())
            <div class="border-t border-[#12355b]/10 px-6 py-4">
                {{ $galleries->links() }}
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <!-- Modal Tambah Galeri -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-galeri" onclick="closeAdminModal('modal-add-galeri')">
        <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Konten Publik</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Galeri Baru</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-galeri')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Jenis Media</label>
                        <select name="media_type" onchange="toggleGalleryMediaFields('add', this.value)" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-bold outline-none focus:border-[#d62828]">
                            <option value="photo">Foto Kegiatan</option>
                            <option value="video">Video YouTube</option>
                        </select>
                    </div>
                    <div id="add-youtube-wrap" class="hidden">
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">URL Video YouTube</label>
                        <input id="add-youtube-input" type="url" name="youtube_url" placeholder="https://www.youtube.com/watch?v=... atau https://youtube.com/shorts/..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        <p class="mt-1 text-[10px] text-[#62758a]">Thumbnail YouTube akan diambil otomatis jika foto sampul tidak diunggah.</p>
                    </div>
                    <div>
                        <label id="add-image-label" class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar / Foto</label>
                        <input id="add-image-input" type="file" name="image" required accept="image/*" class="w-full text-xs text-[#62758a]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul</label>
                        <input type="text" name="title" required placeholder="Contoh: Peresmian Sumur Air Bersih" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori</label>
                        <input type="text" name="category" required placeholder="Contoh: Pendidikan, Kesehatan, Sosial & Kemanusiaan, Lingkungan" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" placeholder="Tuliskan deskripsi kegiatan..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-galeri')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Galeri</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modals Edit Galeri -->
    @foreach($galleries as $gallery)
        @php $isVideoItem = $gallery->isVideo(); @endphp
        <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-edit-galeri-{{ $gallery->id }}" onclick="closeAdminModal('modal-edit-galeri-{{ $gallery->id }}')">
            <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Perbarui Galeri</p>
                        <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Edit Galeri</h3>
                    </div>
                    <button type="button" onclick="closeAdminModal('modal-edit-galeri-{{ $gallery->id }}')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
                </div>
                <form action="{{ route('admin.galeri.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4 p-6 sm:p-8">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Pratinjau Saat Ini</label>
                            <img src="{{ $gallery->thumbnailUrl() }}" alt="{{ $gallery->title }}" class="h-24 w-36 rounded-xl border border-[#12355b]/10 object-cover" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Jenis Media</label>
                            <select name="media_type" onchange="toggleGalleryMediaFields('edit-{{ $gallery->id }}', this.value)" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-bold outline-none focus:border-[#d62828]">
                                <option value="photo" {{ ! $isVideoItem ? 'selected' : '' }}>Foto Kegiatan</option>
                                <option value="video" {{ $isVideoItem ? 'selected' : '' }}>Video YouTube</option>
                            </select>
                        </div>
                        <div id="edit-{{ $gallery->id }}-youtube-wrap" class="{{ $isVideoItem ? '' : 'hidden' }}">
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">URL Video YouTube</label>
                            <input id="edit-{{ $gallery->id }}-youtube-input" type="url" name="youtube_url" value="{{ $gallery->youtube_url }}" {{ $isVideoItem ? 'required' : '' }} placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Upload Gambar Baru (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-xs text-[#62758a]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul</label>
                            <input type="text" name="title" value="{{ $gallery->title }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori</label>
                            <input type="text" name="category" value="{{ $gallery->category }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi (Opsional)</label>
                            <textarea name="description" rows="3" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]">{{ $gallery->description }}</textarea>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                        <button type="button" onclick="closeAdminModal('modal-edit-galeri-{{ $gallery->id }}')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endpush

@push('scripts')
    <script>
        window.toggleGalleryMediaFields = function (prefix, type) {
            const ytWrap = document.getElementById(prefix + '-youtube-wrap');
            const ytInput = document.getElementById(prefix + '-youtube-input');
            const imgInput = document.getElementById(prefix + '-image-input');
            const imgLabel = document.getElementById(prefix + '-image-label');
            const isVideo = type === 'video';

            if (ytWrap) ytWrap.classList.toggle('hidden', !isVideo);
            if (ytInput) ytInput.required = isVideo;
            if (imgInput) imgInput.required = !isVideo;
            if (imgLabel) imgLabel.textContent = isVideo ? 'Gambar Sampul Kustom (Opsional)' : 'Gambar / Foto';
        };
    </script>
@endpush
