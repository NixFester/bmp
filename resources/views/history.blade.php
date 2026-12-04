@extends('layouts.donor', ['activeNav' => 'history'])

@section('title', 'Riwayat & Bukti Donasi — Bakti Merah Putih')

@section('content')
<div class="space-y-6 pb-8">
    <div>
        <h2 class="font-display text-2xl font-extrabold text-[#12355B]">Riwayat &amp; Bukti Donasi</h2>
        <p class="mt-1 text-xs text-[#62758A]">
            Setiap transaksi tersimpan dengan konfirmasi bukti pembayaran, kuitansi resmi, dan penelusuran program.
        </p>
    </div>

    <div class="space-y-4">
        @forelse($donations as $donation)
            @php
                $isSettled = $donation->isSettled();
                $hasConfirmed = $donation->payment_confirmed_at !== null || $donation->hasPaymentProof();
                $txCode = $donation->transaction_id ?: 'BMP-' . str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT);
            @endphp
            <article class="flex flex-col justify-between gap-4 rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-block rounded-md bg-[#F1EEE8] px-2.5 py-0.5 text-[10px] font-bold text-[#12355B]">
                            {{ $donation->campaign->category ?? 'Donasi' }}
                        </span>
                        <span class="text-[10px] font-bold text-[#8192A3]">{{ $txCode }}</span>
                        @if($donation->payment_reference)
                            <span class="rounded-md bg-[#12355B]/[0.06] px-2 py-0.5 text-[10px] font-semibold text-[#62758A]">
                                Ref: {{ $donation->payment_reference }}
                            </span>
                        @endif
                    </div>
                    <h3 class="font-display text-base font-bold text-[#12355B]">
                        {{ $donation->campaign->name ?? 'Program Donasi' }}
                    </h3>
                    <p class="text-xs text-[#62758A]">
                        {{ ($donation->donated_at ?? $donation->created_at)->translatedFormat('d F Y') }} • {{ str_replace('_', ' ', $donation->payment_method ?? 'Transfer Bank') }}
                        @if($donation->donation_type === 'paket')
                            • {{ $donation->package_label ?: 'Paket Donasi' }}
                        @endif
                    </p>
                </div>
                <div class="flex flex-col items-start justify-between gap-2 border-t border-[#12355B]/10 pt-3 sm:items-end sm:border-0 sm:pt-0">
                    <span class="font-display text-lg font-extrabold text-[#D62828]">
                        Rp {{ number_format($donation->amount, 0, ',', '.') }}
                    </span>
                    <span class="flex items-center gap-1 text-xs font-bold {{ $isSettled ? 'text-[#16A34A]' : 'text-[#8A6910]' }}">
                        @if($isSettled)
                            <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                            Tersalurkan
                        @elseif($hasConfirmed)
                            Bukti Terkirim · Menunggu Verifikasi
                        @else
                            Menunggu Konfirmasi Pembayaran
                        @endif
                    </span>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        @if(! $isSettled)
                            <button
                                type="button"
                                data-confirm="{{ json_encode(['id' => $donation->id, 'tx' => $txCode, 'amount' => number_format($donation->amount, 0, ',', '.'), 'ref' => $donation->payment_reference]) }}"
                                onclick="openConfirmPaymentModal(JSON.parse(this.dataset.confirm))"
                                class="inline-flex items-center gap-1 rounded-full bg-[#D62828] px-3 py-1.5 text-[10px] font-bold text-white transition hover:bg-[#b91e26]"
                            >
                                {{ $hasConfirmed ? 'Perbarui Bukti' : 'Konfirmasi Pembayaran' }}
                            </button>
                        @endif
                        @if($donation->hasPaymentProof())
                            <a
                                href="{{ $donation->paymentProofUrl() }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-1 rounded-full border border-[#12355B]/15 bg-[#FBFAF7] px-3 py-1.5 text-[10px] font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                            >
                                Lihat Bukti
                            </a>
                        @endif
                        <a
                            href="{{ route('donations.receipt', $donation) }}"
                            class="inline-flex items-center gap-1 rounded-full border border-[#12355B]/15 bg-[#FBFAF7] px-3 py-1.5 text-[10px] font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                        >
                            Unduh Kuitansi
                        </a>
                        @if($donation->campaign && $donation->campaign->volunteer_target > 0)
                            <a
                                href="{{ route('relawan.daftar', ['campaign_id' => $donation->campaign_id]) }}"
                                class="inline-flex items-center gap-1 rounded-full bg-[#12355B] px-3 py-1.5 text-[10px] font-bold text-white transition hover:bg-[#102A47]"
                            >
                                Jadi Relawan
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-[#12355B]/10 bg-white p-10 text-center shadow-sm">
                <p class="text-sm font-semibold text-[#62758A]">Anda belum memiliki riwayat donasi.</p>
                <a
                    href="{{ route('explore') }}"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#D62828] px-5 py-2.5 text-xs font-bold text-white shadow transition hover:bg-[#b91e26]"
                >
                    Mulai Donasi
                </a>
            </div>
        @endforelse
    </div>

    @if($donations->hasPages())
        <div class="pt-2">
            {{ $donations->links() }}
        </div>
    @endif
</div>

<!-- Modal Konfirmasi Pembayaran -->
<div
    id="modal-confirm-payment"
    class="hidden fixed inset-0 z-[85] flex items-center justify-center bg-[#102A47]/60 p-4 backdrop-blur-sm"
    onclick="closeConfirmPaymentModal()"
>
    <div class="w-full max-w-md rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-[#12355B]/10 px-6 py-4">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#D62828]">Konfirmasi Pembayaran</p>
                <h3 class="mt-0.5 font-display text-lg font-extrabold text-[#12355B]" id="confirm-tx-label">Unggah Bukti Transfer</h3>
            </div>
            <button type="button" onclick="closeConfirmPaymentModal()" class="grid h-8 w-8 place-items-center rounded-full bg-[#F1EEE8] text-[#12355B] hover:bg-[#E5E0D8]">✕</button>
        </div>
        <form id="form-confirm-payment" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4 p-6">
                <div class="rounded-2xl border border-[#12355B]/10 bg-white p-3.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#62758A]">Nominal Donasi</span>
                        <span class="font-display text-base font-extrabold text-[#D62828]" id="confirm-tx-amount">Rp 0</span>
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="confirm-payment-proof">
                        Bukti Pembayaran (JPG/PNG/WEBP/PDF, maks 4MB)
                    </label>
                    <input
                        id="confirm-payment-proof"
                        type="file"
                        name="payment_proof"
                        required
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        class="w-full rounded-xl border border-[#12355B]/15 bg-white px-3 py-2.5 text-xs text-[#62758A]"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="confirm-payment-ref">
                        Nomor Referensi / Catatan Pengirim (Opsional)
                    </label>
                    <input
                        id="confirm-payment-ref"
                        type="text"
                        name="payment_reference"
                        placeholder="Contoh: REF-123456 / a.n. Nama Pengirim"
                        class="w-full rounded-xl border border-[#12355B]/15 bg-white px-3.5 py-2.5 text-xs text-[#12355B] outline-none focus:border-[#D62828]"
                    />
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-[#12355B]/10 bg-white px-6 py-4 rounded-b-3xl">
                <button type="button" onclick="closeConfirmPaymentModal()" class="rounded-xl px-4 py-2 text-xs font-bold text-[#62758A] hover:bg-[#F1EEE8]">Batal</button>
                <button type="submit" class="rounded-xl bg-[#D62828] px-5 py-2 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                    Kirim Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.openConfirmPaymentModal = function (tx) {
        document.getElementById('form-confirm-payment').action = '/history/' + encodeURIComponent(tx.id) + '/confirm-payment';
        document.getElementById('confirm-tx-label').textContent = 'Transaksi ' + (tx.tx || '');
        document.getElementById('confirm-tx-amount').textContent = 'Rp ' + (tx.amount || '0');
        document.getElementById('confirm-payment-ref').value = tx.ref || '';
        document.getElementById('modal-confirm-payment').classList.remove('hidden');
    };

    window.closeConfirmPaymentModal = function () {
        document.getElementById('modal-confirm-payment').classList.add('hidden');
    };
</script>
@endpush
