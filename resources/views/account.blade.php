@extends('layouts.donor', ['activeNav' => 'account'])

@section('title', 'Pengaturan Akun — Bakti Merah Putih')

@section('content')
@php
    $initials = strtoupper(collect(explode(' ', trim($user->name ?? 'D')))->filter()->take(2)->map(fn ($p) => substr($p, 0, 1))->implode('')) ?: 'D';
@endphp

<div class="space-y-6 pb-8">
    <!-- Profile Header Card -->
    <div class="rounded-3xl bg-[#12355B] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-[#D62828] font-display text-2xl font-extrabold text-white">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <h2 class="truncate font-display text-2xl font-extrabold">{{ $user->name }}</h2>
                    <p class="truncate text-xs text-white/70">{{ $user->email }}</p>
                    <span class="mt-2 inline-block rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-bold text-[#F4AAAA]">
                        Donatur Aktif sejak {{ optional($user->created_at)->format('Y') ?? '2026' }}
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4 border-t border-white/15 pt-4 text-center sm:border-t-0 sm:border-l sm:pl-6 sm:pt-0">
                <div>
                    <p class="font-display text-base font-extrabold">Rp {{ number_format($totalDonation, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-white/60">Total Donasi</p>
                </div>
                <div>
                    <p class="font-display text-base font-extrabold">{{ $totalTransactions }}x</p>
                    <p class="text-[10px] text-white/60">Transaksi</p>
                </div>
                <div>
                    <p class="font-display text-base font-extrabold">{{ $supportedPrograms }}</p>
                    <p class="text-[10px] text-white/60">Program</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details Card -->
    <div class="space-y-4 rounded-2xl border border-[#12355B]/10 bg-white p-6 shadow-sm">
        <h3 class="font-display text-base font-bold text-[#12355B]">Pengaturan Profil</h3>
        <div class="flex flex-col justify-between gap-1 border-b border-[#12355B]/10 py-2 text-sm sm:flex-row">
            <span class="text-[#62758A]">Email Terdaftar</span>
            <span class="font-semibold text-[#12355B]">{{ $user->email }}</span>
        </div>
        <div class="flex flex-col justify-between gap-1 border-b border-[#12355B]/10 py-2 text-sm sm:flex-row">
            <span class="text-[#62758A]">Status Notifikasi</span>
            <span class="font-semibold text-[#16A34A]">Aktif (Email &amp; Portal)</span>
        </div>
        <div class="flex flex-col justify-between gap-1 border-b border-[#12355B]/10 py-2 text-sm sm:flex-row">
            <span class="text-[#62758A]">Metode Pembayaran Favorit</span>
            <span class="font-semibold text-[#12355B]">QRIS / E-Wallet</span>
        </div>
        <div class="flex flex-wrap gap-3 pt-2">
            <a
                href="{{ route('sertifikat.download') }}"
                class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-2.5 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                Unduh Sertifikat Kebaikan
            </a>
            <a
                href="{{ route('user.relawan') }}"
                hx-get="{{ route('user.relawan') }}"
                hx-push-url="true"
                hx-target="body"
                hx-swap="outerHTML transition:true"
                class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-2.5 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                Riwayat Relawan
            </a>
            <a
                href="{{ route('privasi') }}"
                class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-2.5 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                Privasi &amp; Keamanan
            </a>
        </div>
    </div>

    <!-- Logout Action -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button
            type="submit"
            class="w-full rounded-2xl border border-[#D62828]/20 bg-[#FFF1F1] py-3.5 text-sm font-bold text-[#D62828] transition hover:bg-[#D62828] hover:text-white"
        >
            Keluar Sesi Portal Donatur
        </button>
    </form>
</div>
@endsection
