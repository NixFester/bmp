@extends('layouts.donor', ['activeNav' => ''])

@section('title', 'Konfirmasi Pembayaran — Bakti Merah Putih')

@section('content')
@php
    $selectedPayment = strtoupper((string) ($payment ?: (auth()->user()->preferred_payment_method ?? 'QRIS')));
    if ($selectedPayment === 'BCA') {
        $selectedPayment = 'VA_BCA';
    } elseif ($selectedPayment === 'BANK-TRANSFER') {
        $selectedPayment = 'TRANSFER_BANK';
    } elseif ($selectedPayment === 'WALLET') {
        $selectedPayment = 'GOPAY';
    }

    $paymentOptions = [
        'QRIS' => ['label' => 'QRIS', 'note' => 'Semua e-wallet & aplikasi mobile banking'],
        'VA_BCA' => ['label' => 'Virtual Account BCA', 'note' => 'Verifikasi otomatis virtual account'],
        'GOPAY' => ['label' => 'E-Wallet (GoPay / OVO / ShopeePay)', 'note' => 'Pembayaran instan dari dompet digital'],
        'TRANSFER_BANK' => ['label' => 'Transfer Bank', 'note' => 'Mandiri, BSI, BRI, dan bank nasional'],
    ];
@endphp

<div class="space-y-6 pb-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#D62828]">Tahap Pembayaran</p>
            <h2 class="mt-1 font-display text-2xl font-extrabold text-[#12355B]">Selesaikan Donasi Anda</h2>
            <p class="mt-1 text-xs text-[#62758A]">
                Periksa kembali program tujuan, nominal donasi, dan metode pembayaran sebelum konfirmasi.
            </p>
        </div>
        <a
            href="{{ route('dashboard') }}"
            class="rounded-xl border border-[#12355B]/15 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
        >
            ← Kembali ke Beranda
        </a>
    </div>

    @if(!empty($nominal) && !empty($campaign_id))
        <div class="grid gap-6 lg:grid-cols-[1.25fr_.9fr]">
            <!-- Checkout Summary & Form -->
            <form method="POST" action="{{ route('pembayaran.process') }}" enctype="multipart/form-data" class="rounded-3xl border border-[#12355B]/10 bg-white p-6 shadow-sm sm:p-7">
                @csrf
                <input type="hidden" name="campaign_id" value="{{ $campaign_id }}" />
                <input type="hidden" name="nominal" value="{{ (int) $nominal }}" />
                <input type="hidden" name="donation_type" value="{{ $donation_type ?? 'umum' }}" />
                <input type="hidden" name="package_label" value="{{ $package_label ?? '' }}" />

                <div class="flex items-start gap-4 border-b border-[#12355B]/10 pb-5">
                    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-[#FFF1F1] text-[#D62828]">
                        <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#F1EEE8] px-2.5 py-0.5 text-[10px] font-bold text-[#12355B]">
                                {{ $category ?: 'Program Sosial' }}
                            </span>
                            @if(($donation_type ?? 'umum') === 'paket')
                                <span class="rounded-full bg-[#FFF1F1] px-2.5 py-0.5 text-[10px] font-bold text-[#D62828]">
                                    {{ $package_label ?: 'Paket Donasi' }}
                                </span>
                            @endif
                        </div>
                        <h3 class="mt-2 font-display text-lg font-extrabold leading-snug text-[#12355B]">
                            {{ $title ?: 'Program Donasi Bakti Merah Putih' }}
                        </h3>
                    </div>
                </div>

                <!-- Donor & Amount Summary -->
                <div class="mt-5 space-y-3 rounded-2xl bg-[#FBFAF7] p-4 text-xs">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-[#62758A]">Donatur</span>
                        <span class="font-bold text-[#12355B]">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-[#62758A]">Email Kuitansi</span>
                        <span class="font-semibold text-[#12355B]">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-t border-[#12355B]/10 pt-3">
                        <span class="font-bold text-[#12355B]">Total Donasi</span>
                        <span class="font-display text-xl font-extrabold text-[#D62828]">
                            Rp {{ number_format((int) $nominal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Payment Method Selector -->
                <div class="mt-6">
                    <p class="mb-2.5 text-xs font-bold text-[#12355B]">Pilih Metode Pembayaran</p>
                    <div class="space-y-2">
                        @foreach($paymentOptions as $code => $meta)
                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border p-3.5 transition {{ $selectedPayment === $code ? 'border-[#12355B] bg-[#12355B]/[0.04]' : 'border-[#12355B]/10 bg-white hover:bg-[#FBFAF7]' }}">
                                <input
                                    type="radio"
                                    name="payment"
                                    value="{{ $code }}"
                                    {{ $selectedPayment === $code ? 'checked' : '' }}
                                    class="h-4 w-4 accent-[#D62828]"
                                />
                                <div>
                                    <span class="block text-xs font-bold text-[#12355B]">{{ $meta['label'] }}</span>
                                    <span class="mt-0.5 block text-[10px] text-[#62758A]">{{ $meta['note'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Confirmation (Optional at checkout, or upload later in History) -->
                <div class="mt-6 space-y-3 rounded-2xl border border-[#12355B]/10 bg-[#FBFAF7] p-4">
                    <div>
                        <p class="text-xs font-bold text-[#12355B]">Konfirmasi Pembayaran (Opsional)</p>
                        <p class="mt-0.5 text-[11px] text-[#62758A]">
                            Sudah transfer? Unggah bukti bayar sekarang atau konfirmasi nanti melalui halaman Riwayat Donasi.
                        </p>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#12355B]" for="checkout-payment-ref">Nomor Referensi / Catatan Transfer (Opsional)</label>
                        <input
                            id="checkout-payment-ref"
                            type="text"
                            name="payment_reference"
                            value="{{ old('payment_reference') }}"
                            placeholder="Contoh: REF-20261204 / Pengirim a.n. Budi"
                            class="w-full rounded-xl border border-[#12355B]/15 bg-white px-3.5 py-2.5 text-xs text-[#12355B] outline-none focus:border-[#D62828]"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-[#12355B]" for="checkout-payment-proof">Unggah Bukti Pembayaran (JPG/PNG/WEBP/PDF, maks 4MB)</label>
                        <input
                            id="checkout-payment-proof"
                            type="file"
                            name="payment_proof"
                            accept=".jpg,.jpeg,.png,.webp,.pdf"
                            class="w-full text-xs text-[#62758A]"
                        />
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-6 w-full rounded-2xl bg-[#D62828] py-3.5 text-sm font-extrabold text-white shadow-lg shadow-[#D62828]/20 transition hover:bg-[#b91e26]"
                >
                    Buat &amp; Konfirmasi Donasi · Rp {{ number_format((int) $nominal, 0, ',', '.') }}
                </button>
            </form>

            <!-- Official QRIS & Transparency Card -->
            <aside class="space-y-4">
                <div class="rounded-3xl border border-[#12355B]/10 bg-white p-6 text-center shadow-sm">
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#D62828]">Kanal Resmi Yayasan</p>
                    <h3 class="mt-1 font-display text-lg font-extrabold text-[#12355B]">Scan QRIS Bakti Merah Putih</h3>
                    <p class="mt-1 text-xs text-[#62758A]">
                        Dapat dipindai melalui aplikasi perbankan atau dompet digital Anda.
                    </p>

                    <div class="mx-auto mt-4 w-fit rounded-2xl border border-dashed border-[#12355B]/20 bg-[#FBFAF7] p-3">
                        <img
                            src="{{ asset('images/payment/qris-default.jpeg') }}"
                            alt="QRIS Resmi Bakti Merah Putih"
                            class="h-52 w-52 rounded-xl object-contain"
                        />
                    </div>

                    <a
                        href="{{ asset('images/payment/qris-default.jpeg') }}"
                        download="QRIS_BaktiMerahPutih.jpeg"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#12355B] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102A47]"
                    >
                        <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" x2="12" y1="15" y2="3" />
                        </svg>
                        Unduh Kode QRIS
                    </a>
                </div>

                <div class="rounded-2xl border border-[#16A34A]/20 bg-[#EAF5EE] p-4 text-xs text-[#246B45]">
                    <p class="font-extrabold">Verifikasi Transparan &amp; Kuitansi PDF</p>
                    <p class="mt-1 leading-5">
                        Setelah bukti pembayaran dikirim, admin memverifikasi transaksi dan menerbitkan status Tersalurkan beserta kuitansi PDF resmi di Riwayat Donasi.
                    </p>
                </div>
            </aside>
        </div>
    @else
        <!-- Empty Checkout State -->
        <div class="rounded-3xl border border-[#12355B]/10 bg-white p-8 text-center shadow-sm sm:p-10">
            <h3 class="font-display text-xl font-extrabold text-[#12355B]">Belum Ada Nominal Donasi Dipilih</h3>
            <p class="mx-auto mt-2 max-w-md text-xs leading-5 text-[#62758A]">
                Pilih program tujuan dan nominal donasi terlebih dahulu sebelum melanjutkan ke tahap pembayaran.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <button
                    type="button"
                    onclick="openDesktopDonationModal()"
                    class="rounded-xl bg-[#D62828] px-5 py-3 text-xs font-bold text-white shadow transition hover:bg-[#b91e26]"
                >
                    Pilih Nominal Donasi
                </button>
                <a
                    href="{{ route('explore') }}"
                    class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-5 py-3 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                >
                    Jelajah Program
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
