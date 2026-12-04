@extends('layouts.admin')

@section('title', 'Legalitas & Transparansi')
@section('eyebrow', 'Transparansi Yayasan')
@section('heading', 'Legalitas & Dokumen Resmi')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[400px_1fr]">
        <!-- Add Legal Document Form -->
        <section class="h-fit rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Tambah Dokumen</p>
            <h2 class="mt-1.5 font-display text-xl font-extrabold">Dokumen Legalitas Baru</h2>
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
                <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                    Simpan Dokumen Legalitas
                </button>
            </form>
        </section>

        <!-- Legal Documents List -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-extrabold">Daftar Dokumen Legalitas ({{ $documents->count() }})</h2>
            </div>

            @forelse($documents as $doc)
                <article class="rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#12355b]/10 px-2.5 py-0.5 text-[10px] font-bold uppercase text-[#12355b]">{{ $doc->document_type }}</span>
                                <span class="rounded-full {{ $doc->status === 'published' ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-gray-100 text-gray-600' }} px-2.5 py-0.5 text-[10px] font-bold">
                                    {{ $doc->status }}
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-base font-extrabold">{{ $doc->title }}</h3>
                            <p class="mt-1 text-xs leading-5 text-[#62758a]">{{ $doc->description }}</p>
                            @if($doc->document_number)
                                <p class="mt-2 text-xs font-bold text-[#12355b]">No. {{ $doc->document_number }}</p>
                            @endif
                            @if($doc->fileUrl())
                                <a href="{{ $doc->fileUrl() }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs font-bold text-[#d62828] hover:underline">
                                    Lihat Berkas →
                                </a>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            <button
                                type="button"
                                data-item="{{ json_encode(['id' => $doc->id, 'title' => $doc->title, 'document_type' => $doc->document_type, 'status' => $doc->status, 'document_number' => $doc->document_number, 'description' => $doc->description]) }}"
                                onclick="openEditLegalModal(JSON.parse(this.dataset.item))"
                                class="rounded-xl border border-[#12355b]/15 px-3 py-1.5 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                            >
                                Edit
                            </button>
                            <form action="{{ route('admin.legalitas.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-[#d62828]/20 bg-[#fff1f1] px-3 py-1.5 text-xs font-bold text-[#d62828] transition hover:bg-[#d62828] hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-[#12355b]/10 bg-white p-8 text-center text-xs text-[#62758a]">
                    Belum ada dokumen legalitas.
                </div>
            @endforelse
        </section>
    </div>
@endsection

@push('modals')
    <!-- Modal Edit Legalitas -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-edit-legalitas" onclick="closeAdminModal('modal-edit-legalitas')">
        <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Perbarui Legalitas</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Edit Dokumen Legalitas</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-edit-legalitas')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form id="form-edit-legalitas" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul Dokumen</label>
                        <input id="edit-legal-title" type="text" name="title" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Jenis</label>
                            <select id="edit-legal-type" name="document_type" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="akta">Akta Yayasan</option>
                                <option value="npwp">NPWP Yayasan</option>
                                <option value="nib">NIB</option>
                                <option value="pub">Izin PUB</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                            <select id="edit-legal-status" name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nomor Resmi (Opsional)</label>
                        <input id="edit-legal-number" type="text" name="document_number" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi</label>
                        <textarea id="edit-legal-desc" name="description" rows="3" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Ganti Berkas (Opsional)</label>
                        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full text-xs text-[#62758a]" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-edit-legalitas')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        window.openEditLegalModal = function (doc) {
            document.getElementById('form-edit-legalitas').action = '/admin/legalitas/' + encodeURIComponent(doc.id);
            document.getElementById('edit-legal-title').value = doc.title || '';
            document.getElementById('edit-legal-type').value = doc.document_type || 'akta';
            document.getElementById('edit-legal-status').value = doc.status || 'published';
            document.getElementById('edit-legal-number').value = doc.document_number || '';
            document.getElementById('edit-legal-desc').value = doc.description || '';
            openAdminModal('modal-edit-legalitas');
        };
    </script>
@endpush
