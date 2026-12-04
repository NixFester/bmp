@extends('layouts.admin')

@section('title', 'Data Donatur')
@section('eyebrow', 'Manajemen Donatur')
@section('heading', 'Data Donatur & Verifikasi')

@section('header-actions')
    <a
        href="{{ route('admin.reports.export', ['format' => 'excel', 'period' => 'semua']) }}"
        class="hidden rounded-xl border border-[#12355b]/15 bg-white px-3.5 py-2 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8] sm:inline-flex"
    >
        Ekspor CSV
    </a>
    <button
        type="button"
        onclick="openAdminModal('modal-add-donatur')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Tambah Donatur
    </button>
@endsection

@section('content')
    <!-- Summary Strip -->
    <section class="grid gap-4 sm:grid-cols-3">
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#12355b]"></span>
            <p class="text-xs font-bold text-[#62758a]">Total Donatur</p>
            <p class="mt-2 font-display text-2xl font-extrabold">{{ number_format($totalDonors, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">Seluruh akun non-admin terdaftar</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#16a34a]"></span>
            <p class="text-xs font-bold text-[#62758a]">Terverifikasi</p>
            <p class="mt-2 font-display text-2xl font-extrabold">{{ number_format($verifiedCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">Akun donatur tervalidasi</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d4a017]"></span>
            <p class="text-xs font-bold text-[#62758a]">Menunggu Verifikasi</p>
            <p class="mt-2 font-display text-2xl font-extrabold">{{ number_format($pendingCount, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">{{ $pendingRequestsCount ?? 0 }} pengajuan berkas aktif</p>
        </article>
    </section>

    <!-- Filter Bar -->
    <section class="mt-6 rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.donatur') }}" method="GET" class="grid gap-3 md:grid-cols-[1.5fr_220px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, email, atau nomor telepon..."
                class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs outline-none transition focus:border-[#d62828] focus:bg-white"
            />
            <select
                name="verification_status"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Verifikasi</option>
                <option value="verified" {{ request('verification_status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="pending" {{ request('verification_status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="rejected" {{ request('verification_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="suspended" {{ request('verification_status') === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                    Filter
                </button>
                @if(request()->filled('search') || request()->filled('verification_status'))
                    <a href="{{ route('admin.donatur') }}" class="rounded-xl border border-[#12355b]/15 px-3.5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Donors Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="border-b border-[#12355b]/10 px-6 py-5">
            <h2 class="font-display text-lg font-extrabold">Daftar Donatur</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Menampilkan {{ $donors->count() }} dari {{ $donors->total() }} donatur.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Donatur</th>
                        <th class="px-5 py-3.5 font-bold">Kontak</th>
                        <th class="px-5 py-3.5 font-bold">Total Settled</th>
                        <th class="px-5 py-3.5 font-bold">RFM</th>
                        <th class="px-5 py-3.5 font-bold">Verifikasi &amp; Berkas</th>
                        <th class="px-5 py-3.5 font-bold">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($donors as $donor)
                        @php
                            $dInitials = $donor->initials();
                            $dAvatar = $donor->avatarUrl();
                            $vStatus = $donor->verification_status ?? 'pending';
                            $docUrl = $donor->verificationDocumentUrl();
                        @endphp
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-full bg-[#12355b]/10 text-[11px] font-extrabold text-[#12355b]">
                                        @if($dAvatar)
                                            <img src="{{ $dAvatar }}" alt="{{ $donor->name }}" class="h-full w-full object-cover" />
                                        @else
                                            {{ $dInitials }}
                                        @endif
                                    </span>
                                    <div>
                                        <p class="font-bold text-[#12355b]">{{ $donor->name }}</p>
                                        @if($donor->notes)
                                            <p class="max-w-[200px] truncate text-[10px] text-[#8192a3]">{{ $donor->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-[#12355b]">{{ $donor->email }}</p>
                                <p class="mt-0.5 text-[11px] text-[#8192a3]">{{ $donor->phone ?: 'Belum ada nomor' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-extrabold text-[#d62828]">Rp {{ number_format((int) ($donor->donations_sum_amount ?? 0), 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-[10px] text-[#8192a3]">{{ (int) ($donor->donations_count ?? 0) }} transaksi settled</p>
                            </td>
                            <td class="px-5 py-4">
                                @if($donor->rfm_score)
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-[11px] font-extrabold {{ str_contains((string) $donor->rfm_score, 'A') ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-[#12355b]/10 text-[#12355b]' }}">
                                        {{ $donor->rfm_score }}
                                    </span>
                                @else
                                    <span class="text-[11px] text-[#8192a3]">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if($vStatus === 'verified')
                                    <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Terverifikasi</span>
                                @elseif($vStatus === 'rejected')
                                    <span class="rounded-full bg-[#d62828]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#d62828]">Ditolak</span>
                                @elseif($vStatus === 'suspended')
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#62758a]">Ditangguhkan</span>
                                @else
                                    <span class="rounded-full bg-[#d4a017]/[0.12] px-2.5 py-1 text-[10px] font-extrabold text-[#8a6910]">Menunggu</span>
                                @endif
                                @if($docUrl)
                                    <div class="mt-1.5">
                                        <a href="{{ $docUrl }}" target="_blank" rel="noopener" class="text-[10px] font-bold text-[#d62828] hover:underline">
                                            Dokumen Verifikasi ↗
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-[#62758a]">
                                {{ $donor->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($vStatus !== 'verified')
                                        <form action="{{ route('admin.donatur.update', $donor) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="verification_status" value="verified" />
                                            <button type="submit" class="rounded-lg bg-[#16a34a] px-2.5 py-1.5 text-[10px] font-bold text-white transition hover:bg-[#15803d]">
                                                Verifikasi
                                            </button>
                                        </form>
                                        @if($vStatus === 'pending')
                                            <form action="{{ route('admin.donatur.update', $donor) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="verification_status" value="rejected" />
                                                <button type="submit" class="rounded-lg border border-[#d62828]/20 bg-[#fff1f1] px-2.5 py-1.5 text-[10px] font-bold text-[#d62828] transition hover:bg-[#d62828] hover:text-white">
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                    <button
                                        type="button"
                                        data-item="{{ json_encode(['id' => $donor->id, 'name' => $donor->name, 'email' => $donor->email, 'phone' => $donor->phone, 'verification_status' => $vStatus, 'notes' => $donor->notes, 'verification_note' => $donor->verification_note]) }}"
                                        onclick="openDonorEditModal(JSON.parse(this.dataset.item))"
                                        class="rounded-lg border border-[#12355b]/15 px-3 py-1.5 text-[11px] font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                                    >
                                        Kelola
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Tidak ada data donatur yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($donors->hasPages())
            <div class="border-t border-[#12355b]/10 px-6 py-4">
                {{ $donors->links() }}
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <!-- Modal Tambah Donatur -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-donatur" onclick="closeAdminModal('modal-add-donatur')">
        <div class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Manajemen Donatur</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Donatur Baru</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-donatur')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.donatur.store') }}" method="POST">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama donatur" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Email</label>
                            <input type="email" name="email" required placeholder="donatur@email.com" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Telepon</label>
                            <input type="text" name="phone" placeholder="+62 812..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status Verifikasi</label>
                        <select name="verification_status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                            <option value="verified">Terverifikasi</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="suspended">Ditangguhkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Catatan Internal</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-donatur')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Donatur</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kelola Donatur -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-edit-donatur" onclick="closeAdminModal('modal-edit-donatur')">
        <div class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Verifikasi &amp; Profil</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]" id="edit-donor-title">Kelola Donatur</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-edit-donatur')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form id="form-edit-donatur" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4 p-6 sm:p-8">
                    <div class="rounded-2xl border border-[#12355b]/10 bg-white p-3.5 text-xs">
                        <p class="font-bold text-[#12355b]" id="edit-donor-name"></p>
                        <p class="mt-0.5 text-[#62758a]" id="edit-donor-email"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status Verifikasi</label>
                        <select id="edit-donor-status" name="verification_status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                            <option value="verified">Terverifikasi</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="rejected">Ditolak</option>
                            <option value="suspended">Ditangguhkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Catatan Verifikasi untuk Donatur</label>
                        <input id="edit-donor-vnote" type="text" name="verification_note" placeholder="Contoh: Dokumen identitas jelas dan sesuai" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nomor Telepon</label>
                        <input id="edit-donor-phone" type="text" name="phone" placeholder="+62 812..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Catatan Internal</label>
                        <textarea id="edit-donor-notes" name="notes" rows="2" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-edit-donatur')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        window.openDonorEditModal = function (donor) {
            document.getElementById('form-edit-donatur').action = '/admin/donatur/' + encodeURIComponent(donor.id);
            document.getElementById('edit-donor-name').textContent = donor.name || '';
            document.getElementById('edit-donor-email').textContent = donor.email || '';
            document.getElementById('edit-donor-status').value = donor.verification_status || 'pending';
            document.getElementById('edit-donor-vnote').value = donor.verification_note || '';
            document.getElementById('edit-donor-phone').value = donor.phone || '';
            document.getElementById('edit-donor-notes').value = donor.notes || '';
            openAdminModal('modal-edit-donatur');
        };
    </script>
@endpush
