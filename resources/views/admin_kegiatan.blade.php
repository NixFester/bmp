@extends('layouts.admin')

@section('title', 'Kegiatan & Program')
@section('eyebrow', 'Operasional Program')
@section('heading', 'Kegiatan & Kampanye Donasi')

@section('header-actions')
    <button
        type="button"
        onclick="openAdminModal('modal-add-kegiatan')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Tambah Kegiatan
    </button>
@endsection

@section('content')
    @php
        $standardCategories = ['Pendidikan', 'Kesehatan', 'Sosial & Kemanusiaan', 'Lingkungan', 'Fasilitas Ibadah'];
    @endphp

    <!-- Filter Bar -->
    <section class="rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.kegiatan') }}" method="GET" class="grid gap-3 md:grid-cols-[1.4fr_180px_200px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama program, lokasi, atau kategori..."
                class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs outline-none transition focus:border-[#d62828] focus:bg-white"
            />
            <select
                name="status"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Berjalan" {{ request('status') === 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <select
                name="category"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                    Filter
                </button>
                @if(request()->filled('search') || request()->filled('status') || request()->filled('category'))
                    <a href="{{ route('admin.kegiatan') }}" class="rounded-xl border border-[#12355b]/15 px-3.5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Campaign Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5">
            <div>
                <h2 class="font-display text-lg font-extrabold">Daftar Program &amp; Kegiatan</h2>
                <p class="mt-0.5 text-xs text-[#62758a]">Total {{ $campaigns->total() }} program terdaftar di database.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1020px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Program</th>
                        <th class="px-5 py-3.5 font-bold">Lokasi</th>
                        <th class="px-5 py-3.5 font-bold">Terkumpul / Target</th>
                        <th class="px-5 py-3.5 font-bold">Kategori</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold">RFM</th>
                        <th class="px-5 py-3.5 font-bold">Relawan</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($campaigns as $campaign)
                        @php
                            $raised = (int) ($campaign->donations_sum_amount ?? 0);
                            $target = max((int) ($campaign->nominal ?? 0), 1);
                            $percent = min(100, (int) round(($raised / $target) * 100));
                            $imgUrl = $campaign->imageUrl();
                        @endphp
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if($imgUrl)
                                        <img src="{{ $imgUrl }}" alt="{{ $campaign->name }}" class="h-11 w-14 shrink-0 rounded-xl border border-[#12355b]/10 object-cover" />
                                    @else
                                        <div class="grid h-11 w-14 shrink-0 place-items-center rounded-xl border border-[#12355b]/10 bg-[#f5f6f8] text-[#8192a3]">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="max-w-[230px] truncate font-extrabold text-[#12355b]">{{ $campaign->name }}</p>
                                        @if($campaign->activity_date)
                                            <p class="mt-0.5 text-[11px] text-[#8192a3]">
                                                {{ \Carbon\Carbon::parse($campaign->activity_date)->translatedFormat('d M Y') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium text-[#62758a]">{{ $campaign->location }}</td>
                            <td class="px-5 py-4">
                                <div class="w-44">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-extrabold text-[#d62828]">Rp {{ number_format($raised, 0, ',', '.') }}</span>
                                        <span class="text-[10px] font-bold text-[#8192a3]">{{ $percent }}%</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-[#eeeae4]">
                                        <div class="h-full rounded-full bg-[#d62828]" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <p class="mt-1 text-[10px] text-[#8192a3]">Target Rp {{ number_format($campaign->nominal, 0, ',', '.') }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#12355b]/[0.07] px-2.5 py-1 text-[10px] font-bold text-[#12355b]">
                                    {{ $campaign->category ?: 'Umum' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($campaign->status === 'Aktif')
                                    <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Aktif</span>
                                @elseif($campaign->status === 'Berjalan')
                                    <span class="rounded-full bg-[#d4a017]/[0.12] px-2.5 py-1 text-[10px] font-extrabold text-[#8a6910]">Berjalan</span>
                                @else
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#62758a]">{{ $campaign->status }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-[11px] font-extrabold {{ str_contains((string) $campaign->rfm_score, 'A') ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-[#12355b]/10 text-[#12355b]' }}">
                                    {{ $campaign->rfm_score }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @if($campaign->volunteer_target > 0)
                                    <span class="rounded-full bg-[#12355b]/[0.07] px-2.5 py-1 text-[10px] font-bold text-[#12355b]">
                                        {{ $campaign->volunteers_count }} / {{ $campaign->volunteer_target }} SDM
                                    </span>
                                @else
                                    <span class="text-[11px] text-[#8192a3]">Non-relawan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.kegiatan.show', $campaign->id) }}"
                                        class="rounded-lg border border-[#12355b]/15 px-2.5 py-1.5 text-[11px] font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                                    >
                                        Detail
                                    </a>
                                    <button
                                        type="button"
                                        onclick="openAdminModal('modal-edit-kegiatan-{{ $campaign->id }}')"
                                        class="rounded-lg border border-[#12355b]/15 px-2.5 py-1.5 text-[11px] font-bold text-[#62758a] transition hover:bg-[#f1eee8] hover:text-[#12355b]"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.kegiatan.destroy', $campaign->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-[#d62828]/20 bg-[#fff1f1] px-2.5 py-1.5 text-[11px] font-bold text-[#d62828] transition hover:bg-[#d62828] hover:text-white"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Belum ada program kegiatan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="border-t border-[#12355b]/10 px-6 py-4">
                {{ $campaigns->links() }}
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <!-- Modal Tambah Kegiatan -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-kegiatan" onclick="closeAdminModal('modal-add-kegiatan')">
        <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Program Sosial</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Kegiatan Baru</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-kegiatan')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Kegiatan</label>
                        <input type="text" name="name" required placeholder="Contoh: Beasiswa Anak Pedalaman" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori Kegiatan</label>
                            <select name="category" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                @foreach($standardCategories as $stdCat)
                                    <option value="{{ $stdCat }}">{{ $stdCat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Target Relawan SDM</label>
                            <input type="number" name="volunteer_target" value="0" min="0" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Lokasi</label>
                            <input type="text" name="location" required placeholder="Contoh: Papua Barat" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Target Nominal (Rp)</label>
                            <input type="number" name="nominal" min="0" required placeholder="100000000" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">RFM Score</label>
                            <select name="rfm_score" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                            <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="Aktif">Aktif</option>
                                <option value="Berjalan">Berjalan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Tanggal Kegiatan</label>
                            <input type="date" name="activity_date" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi Kegiatan</label>
                        <textarea name="description" rows="3" placeholder="Tuliskan detail kegiatan..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar / Thumbnail</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-[#62758a]" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-kegiatan')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Kegiatan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modals Edit Kegiatan -->
    @foreach($campaigns as $campaign)
        <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-edit-kegiatan-{{ $campaign->id }}" onclick="closeAdminModal('modal-edit-kegiatan-{{ $campaign->id }}')">
            <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Perbarui Program</p>
                        <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Edit Kegiatan</h3>
                    </div>
                    <button type="button" onclick="closeAdminModal('modal-edit-kegiatan-{{ $campaign->id }}')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
                </div>
                <form action="{{ route('admin.kegiatan.update', $campaign->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4 p-6 sm:p-8">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Kegiatan</label>
                            <input type="text" name="name" value="{{ $campaign->name }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori Kegiatan</label>
                                <select name="category" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                    @if($campaign->category && ! in_array($campaign->category, $standardCategories, true))
                                        <option value="{{ $campaign->category }}" selected>{{ $campaign->category }}</option>
                                    @endif
                                    @foreach($standardCategories as $stdCat)
                                        <option value="{{ $stdCat }}" {{ $campaign->category === $stdCat ? 'selected' : '' }}>{{ $stdCat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Target Relawan SDM</label>
                                <input type="number" name="volunteer_target" value="{{ $campaign->volunteer_target }}" min="0" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Lokasi</label>
                                <input type="text" name="location" value="{{ $campaign->location }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Target Nominal (Rp)</label>
                                <input type="number" name="nominal" value="{{ $campaign->nominal }}" min="0" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">RFM Score</label>
                                <select name="rfm_score" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                    <option value="A+" {{ $campaign->rfm_score === 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A" {{ $campaign->rfm_score === 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ $campaign->rfm_score === 'B' ? 'selected' : '' }}>B</option>
                                    <option value="C" {{ $campaign->rfm_score === 'C' ? 'selected' : '' }}>C</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                                <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                    <option value="Aktif" {{ $campaign->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Berjalan" {{ $campaign->status === 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                                    <option value="Selesai" {{ $campaign->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Tanggal Kegiatan</label>
                                <input type="date" name="activity_date" value="{{ $campaign->activity_date }}" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi Kegiatan</label>
                            <textarea name="description" rows="3" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]">{{ $campaign->description }}</textarea>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Gambar / Thumbnail</label>
                            @if($campaign->imageUrl())
                                <div class="mb-2">
                                    <img src="{{ $campaign->imageUrl() }}" alt="{{ $campaign->name }}" class="h-24 w-32 rounded-xl border border-[#12355b]/10 object-cover" />
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*" class="w-full text-xs text-[#62758a]" />
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                        <button type="button" onclick="closeAdminModal('modal-edit-kegiatan-{{ $campaign->id }}')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endpush
