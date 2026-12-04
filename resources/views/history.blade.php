@extends('layouts.donor', ['activeNav' => 'history'])

@section('title', 'Riwayat & Bukti Donasi — Bakti Merah Putih')

@section('content')
<div class="space-y-6 pb-8">
    <div>
        <h2 class="font-display text-2xl font-extrabold text-[#12355B]">Riwayat &amp; Bukti Donasi</h2>
        <p class="mt-1 text-xs text-[#62758A]">
            Setiap transaksi tersimpan dengan kuitansi resmi dan link penelusuran program.
        </p>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-[#16A34A]/20 bg-[#16A34A]/10 px-4 py-3 text-xs font-bold text-[#16813d]">
            <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="16">
                <path d="m5 12 4 4L19 6" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($donations as $donation)
            @php
                $isSettled = $donation->isSettled();
                $txCode = $donation->transaction_id ?: 'BMP-' . str_pad((string) $donation->id, 5, '0', STR_PAD_LEFT);
            @endphp
            <article class="flex flex-col justify-between gap-4 rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-block rounded-md bg-[#F1EEE8] px-2.5 py-0.5 text-[10px] font-bold text-[#12355B]">
                            {{ $donation->campaign->category ?? 'Donasi' }}
                        </span>
                        <span class="text-[10px] font-bold text-[#8192A3]">{{ $txCode }}</span>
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
                <div class="flex items-center justify-between gap-2 border-t border-[#12355B]/10 pt-3 sm:flex-col sm:items-end sm:border-0 sm:pt-0">
                    <span class="font-display text-lg font-extrabold text-[#D62828]">
                        Rp {{ number_format($donation->amount, 0, ',', '.') }}
                    </span>
                    <span class="flex items-center gap-1 text-xs font-bold {{ $isSettled ? 'text-[#16A34A]' : 'text-[#D4A017]' }}">
                        @if($isSettled)
                            <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                        @endif
                        {{ $isSettled ? 'Tersalurkan' : 'Menunggu Verifikasi' }}
                    </span>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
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
                    hx-get="{{ route('explore') }}"
                    hx-push-url="true"
                    hx-target="body"
                    hx-swap="outerHTML transition:true"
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
@endsection
