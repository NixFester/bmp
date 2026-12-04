@extends('layouts.admin')

@section('title', 'Galeri Foto')
@section('eyebrow', 'Konten Publik')
@section('heading', 'Kelola Galeri Foto')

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
            <h2 class="font-display text-lg font-extrabold">Daftar Foto Galeri</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Menampilkan {{ $galleries->count() }} dari {{ $galleries->total() }} item galeri.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Foto</th>
                        <th class="px-5 py-3.5 font-bold">Judul &amp; Deskripsi</th>
                        <th class="px-5 py-3.5 font-bold">Kategori</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($galleries as $gallery)
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="h-14 w-20 rounded-xl border border-[#12355b]/10 object-cover" />
                            </td>
                            <td class="max-w-md px-5 py-4">
                                <p class="font-bold text-[#12355b]">{{ $gallery->title }}</p>
                                @if($gallery->description)
                                    <p class="mt-0.5 line-clamp-2 text-[11px] text-[#62758a]">{{ $gallery->description }}</p>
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
                            <td colspan="4" class="px-5 py-12 text-center text-xs text-[#62758a]">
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
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar / Foto</label>
                        <input type="file" name="image" required accept="image/*" class="w-full text-xs text-[#62758a]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul</label>
                        <input type="text" name="title" required placeholder="Contoh: Peresmian Gedung Sekolah" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori</label>
                        <input type="text" name="category" required placeholder="Contoh: Pendidikan, Kesehatan, Lingkungan" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" placeholder="Tuliskan deskripsi galeri..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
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
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar Saat Ini</label>
                            <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="h-24 w-32 rounded-xl border border-[#12355b]/10 object-cover" />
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
