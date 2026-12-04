@extends('layouts.donor', ['activeNav' => 'account'])

@section('title', 'Pengaturan Akun — Bakti Merah Putih')

@section('content')
@php
    $initials = strtoupper(collect(explode(' ', trim($user->name ?? 'D')))->filter()->take(2)->map(fn ($p) => substr($p, 0, 1))->implode('')) ?: 'D';
@endphp

<div class="space-y-6 pb-8">
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-[#16A34A]/20 bg-[#16A34A]/10 px-4 py-3 text-xs font-bold text-[#16813d]">
            <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="16">
                <path d="m5 12 4 4L19 6" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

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

    <!-- Profile Settings Form -->
    <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4 rounded-2xl border border-[#12355B]/10 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between">
            <h3 class="font-display text-base font-bold text-[#12355B]">Pengaturan Profil</h3>
            <span class="rounded-full bg-[#16A34A]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#16A34A]">
                {{ ucfirst($user->verification_status ?? 'verified') }}
            </span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs font-bold text-[#12355B]" for="profile-name">Nama Lengkap</label>
                <input
                    id="profile-name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $user->name) }}"
                    class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs font-semibold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                />
                @error('name')
                    <p class="mt-1 text-[11px] font-semibold text-[#D62828]">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-[#12355B]" for="profile-phone">Nomor Telepon / WhatsApp</label>
                <input
                    id="profile-phone"
                    name="phone"
                    type="text"
                    placeholder="+62 812 xxxx xxxx"
                    value="{{ old('phone', $user->phone) }}"
                    class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs font-semibold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                />
                @error('phone')
                    <p class="mt-1 text-[11px] font-semibold text-[#D62828]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-xs font-bold text-[#12355B]" for="profile-payment">Metode Pembayaran Favorit</label>
                <select
                    id="profile-payment"
                    name="preferred_payment_method"
                    class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs font-semibold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                >
                    @foreach(['QRIS' => 'QRIS / All E-Wallet', 'GOPAY' => 'E-Wallet (GoPay / OVO / ShopeePay)', 'VA_BCA' => 'Virtual Account BCA', 'TRANSFER_BANK' => 'Transfer Bank (Mandiri / BSI / BRI)'] as $code => $label)
                        <option value="{{ $code }}" {{ old('preferred_payment_method', $user->preferred_payment_method ?? 'QRIS') === $code ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <label class="flex w-full cursor-pointer items-center justify-between rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs font-semibold text-[#12355B]">
                    <span>Notifikasi Laporan &amp; Program</span>
                    <input
                        type="checkbox"
                        name="notifications_enabled"
                        value="1"
                        {{ old('notifications_enabled', $user->notifications_enabled ?? true) ? 'checked' : '' }}
                        class="h-4 w-4 accent-[#D62828]"
                    />
                </label>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#12355B]/10 pt-4">
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('sertifikat.download') }}"
                    class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                >
                    Unduh Sertifikat Kebaikan
                </a>
                <a
                    href="{{ route('user.relawan') }}"
                    hx-get="{{ route('user.relawan') }}"
                    hx-push-url="true"
                    hx-target="body"
                    hx-swap="outerHTML transition:true"
                    class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                >
                    Riwayat Relawan
                </a>
                <a
                    href="{{ route('privasi') }}"
                    class="rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                >
                    Privasi &amp; Keamanan
                </a>
            </div>
            <button
                type="submit"
                class="rounded-xl bg-[#12355B] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#102A47]"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>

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
