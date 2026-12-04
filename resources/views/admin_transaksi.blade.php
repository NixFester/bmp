@extends('layouts.admin')

@section('title', 'Transaksi Donasi')
@section('eyebrow', 'Operasional Keuangan')
@section('heading', 'Riwayat Transaksi Donasi')

@section('header-actions')
    <a
        href="{{ route('admin.reports.export', ['format' => 'pdf', 'period' => 'bulanan', 'status' => request('status', 'all'), 'type' => request('type', 'all')]) }}"
        class="hidden rounded-xl border border-[#12355b]/15 bg-white px-3.5 py-2 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8] sm:inline-flex"
    >
        Ekspor PDF
    </a>
    <a
        href="{{ route('admin.reports.export', ['format' => 'excel', 'period' => 'bulanan', 'status' => request('status', 'all'), 'type' => request('type', 'all')]) }}"
        class="hidden rounded-xl border border-[#12355b]/15 bg-white px-3.5 py-2 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8] md:inline-flex"
    >
        Ekspor CSV
    </a>
    <button
        type="button"
        onclick="openAdminModal('modal-add-donasi')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Catat Donasi
    </button>
@endsection

@section('content')
    <!-- Summary Strip -->
    <section class="grid gap-4 sm:grid-cols-2">
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#16a34a]"></span>
            <p class="text-xs font-bold text-[#62758a]">Total Dana Settled</p>
            <p class="mt-2 font-display text-2xl font-extrabold">Rp {{ number_format($settledTotal, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">{{ $settledCount }} transaksi terverifikasi</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d4a017]"></span>
            <p class="text-xs font-bold text-[#62758a]">Total Dana Unsettled</p>
            <p class="mt-2 font-display text-2xl font-extrabold">Rp {{ number_format($unsettledTotal, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">{{ $unsettledCount }} transaksi menunggu settlement</p>
        </article>
    </section>

    <!-- Filter Bar -->
    <section class="mt-6 rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.transaksi') }}" method="GET" class="grid gap-3 md:grid-cols-[1.4fr_180px_180px_auto]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari ID transaksi, nama donatur, atau program..."
                class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs outline-none transition focus:border-[#d62828] focus:bg-white"
            />
            <select
                name="status"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Settlement</option>
                <option value="settled" {{ request('status') === 'settled' ? 'selected' : '' }}>Settled</option>
                <option value="unsettled" {{ request('status') === 'unsettled' ? 'selected' : '' }}>Unsettled</option>
            </select>
            <select
                name="type"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                <option value="">Semua Jenis</option>
                <option value="umum" {{ request('type') === 'umum' ? 'selected' : '' }}>Donasi Umum</option>
                <option value="paket" {{ request('type') === 'paket' ? 'selected' : '' }}>Paket Donasi</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                    Filter
                </button>
                @if(request()->filled('search') || request()->filled('status') || request()->filled('type'))
                    <a href="{{ route('admin.transaksi') }}" class="rounded-xl border border-[#12355b]/15 px-3.5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Transactions Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="border-b border-[#12355b]/10 px-6 py-5">
            <h2 class="font-display text-lg font-extrabold">Daftar Transaksi</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Menampilkan {{ $donations->count() }} dari {{ $donations->total() }} catatan transaksi.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">ID &amp; Tanggal</th>
                        <th class="px-5 py-3.5 font-bold">Donatur</th>
                        <th class="px-5 py-3.5 font-bold">Program</th>
                        <th class="px-5 py-3.5 font-bold">Jenis</th>
                        <th class="px-5 py-3.5 font-bold">Metode</th>
                        <th class="px-5 py-3.5 font-bold">Nominal</th>
                        <th class="px-5 py-3.5 font-bold">Settlement</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($donations as $donation)
                        @php
                            $txCode = $donation->transaction_id ?: 'BMP-' . str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT);
                            $donorDisplay = $donation->donor_name ?: ($donation->user?->name ?? 'Hamba Allah');
                            $isSettled = $donation->settlement_status === 'settled';
                            $nextSettlement = $isSettled ? 'unsettled' : 'settled';
                            $txDate = ($donation->donated_at ?? $donation->created_at)?->format('d M Y, H:i') ?? '-';
                        @endphp
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <p class="font-extrabold text-[#12355b]">{{ $txCode }}</p>
                                <p class="mt-0.5 text-[10px] text-[#8192a3]">{{ $txDate }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#12355b]">{{ $donorDisplay }}</p>
                                @if($donation->user?->email)
                                    <p class="mt-0.5 text-[10px] text-[#8192a3]">{{ $donation->user->email }}</p>
                                @endif
                            </td>
                            <td class="max-w-[230px] px-5 py-4">
                                <p class="truncate font-bold text-[#12355b]" title="{{ $donation->campaign?->name ?? 'Program Donasi' }}">
                                    {{ $donation->campaign?->name ?? 'Program Donasi' }}
                                </p>
                                <p class="mt-0.5 text-[10px] text-[#8192a3]">{{ $donation->campaign?->category ?? 'Umum' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#12355b]/[0.07] px-2.5 py-1 text-[10px] font-bold text-[#12355b]">
                                    {{ $donation->donation_type === 'paket' ? ($donation->package_label ?: 'Paket') : 'Umum' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-lg border border-[#12355b]/10 bg-[#f8f8f7] px-2.5 py-1 text-[10px] font-bold text-[#62758a]">
                                    {{ str_replace('_', ' ', (string) ($donation->payment_method ?: 'QRIS')) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-extrabold text-[#d62828]">
                                Rp {{ number_format((int) $donation->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @if($isSettled)
                                    <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Settled</span>
                                @elseif($donation->payment_confirmed_at || $donation->hasPaymentProof())
                                    <span class="rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#12355b]">Bukti Terkirim</span>
                                @else
                                    <span class="rounded-full bg-[#d4a017]/[0.12] px-2.5 py-1 text-[10px] font-extrabold text-[#8a6910]">Unsettled</span>
                                @endif
                                @if($donation->payment_reference)
                                    <p class="mt-1 text-[10px] text-[#62758a]">Ref: {{ $donation->payment_reference }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($donation->hasPaymentProof())
                                        <a
                                            href="{{ $donation->paymentProofUrl() }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="rounded-lg border border-[#12355b]/15 px-2.5 py-1.5 text-[10px] font-bold text-[#12355b] hover:bg-[#f1eee8]"
                                        >
                                            Lihat Bukti
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.transaksi.settlement', $donation) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="settlement_status" value="{{ $nextSettlement }}" />
                                        <button
                                            type="submit"
                                            class="{{ $isSettled ? 'rounded-lg border border-[#12355b]/15 px-2.5 py-1.5 text-[10px] font-bold text-[#62758a] hover:bg-[#f1eee8]' : 'rounded-lg bg-[#16a34a] px-2.5 py-1.5 text-[10px] font-bold text-white hover:bg-[#15803d]' }}"
                                        >
                                            {{ $isSettled ? 'Set Unsettled' : 'Verifikasi Settle' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Belum ada transaksi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($donations->hasPages())
            <div class="border-t border-[#12355b]/10 px-6 py-4">
                {{ $donations->links() }}
            </div>
        @endif
    </section>
@endsection

@push('modals')
    <!-- Modal Catat Donasi Manual -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-donasi" onclick="closeAdminModal('modal-add-donasi')">
        <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Transaksi Masuk</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Catat Donasi Manual</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-donasi')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.transaksi.store') }}" method="POST">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Program Tujuan</label>
                        <select name="campaign_id" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                            @foreach($campaigns as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Donatur</label>
                            <input type="text" name="donor_name" required placeholder="Nama donatur" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Akun Donatur (Opsional)</label>
                            <select name="user_id" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="">Donasi Offline / Non-akun</option>
                                @foreach($donorsList as $donorItem)
                                    <option value="{{ $donorItem->id }}">{{ $donorItem->name }} ({{ $donorItem->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nominal (Rp)</label>
                            <input type="number" name="amount" min="1000" required placeholder="100000" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Metode Pembayaran</label>
                            <select name="payment_method" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="QRIS">QRIS / E-Wallet</option>
                                <option value="VA_BCA">VA BCA</option>
                                <option value="TRANSFER_BANK">Transfer Bank</option>
                                <option value="GOPAY">GoPay / OVO</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Jenis Donasi</label>
                            <select name="donation_type" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="umum">Donasi Umum</option>
                                <option value="paket">Paket Donasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status Settlement</label>
                            <select name="settlement_status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="settled">Settled</option>
                                <option value="unsettled">Unsettled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-donasi')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
@endpush
