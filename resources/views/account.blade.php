@extends('layouts.donor', ['activeNav' => 'account'])

@section('title', 'Pengaturan Akun — Bakti Merah Putih')

@section('content')
@php
    $initials = $user->initials();
    $avatarUrl = $user->avatarUrl();
    $vStatus = $user->verification_status ?? 'pending';
    $hasVerificationDoc = ! empty($user->verification_document_path);
@endphp

<div class="space-y-6 pb-8">
    <!-- Profile Header Card -->
    <div class="rounded-3xl bg-[#12355B] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-full bg-[#D62828] font-display text-2xl font-extrabold text-white ring-2 ring-white/20">
                    @if($avatarUrl)
                        <img id="account-avatar-img" src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                    @else
                        <img id="account-avatar-img" src="" alt="{{ $user->name }}" class="hidden h-full w-full object-cover" />
                        <span id="account-avatar-initials">{{ $initials }}</span>
                    @endif
                </div>
                <div class="min-w-0">
                    <h2 class="truncate font-display text-2xl font-extrabold">{{ $user->name }}</h2>
                    <p class="truncate text-xs text-white/70">{{ $user->email }}</p>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <span class="inline-block rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-bold text-[#F4AAAA]">
                            Donatur Aktif sejak {{ optional($user->created_at)->format('Y') ?? '2026' }}
                        </span>
                        <span class="inline-block rounded-full px-2.5 py-1 text-[10px] font-bold {{ $vStatus === 'verified' ? 'bg-[#16A34A] text-white' : ($vStatus === 'rejected' ? 'bg-[#D62828] text-white' : 'bg-[#D4A017] text-[#12355B]') }}">
                            {{ $vStatus === 'verified' ? '✓ Terverifikasi' : ($vStatus === 'rejected' ? 'Verifikasi Ditolak' : 'Menunggu Verifikasi') }}
                        </span>
                    </div>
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

    <!-- Profile & Avatar Settings Form -->
    <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-[#12355B]/10 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between">
            <h3 class="font-display text-base font-bold text-[#12355B]">Pengaturan Profil &amp; Foto</h3>
            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $vStatus === 'verified' ? 'bg-[#16A34A]/10 text-[#16A34A]' : ($vStatus === 'rejected' ? 'bg-[#D62828]/10 text-[#D62828]' : 'bg-[#D4A017]/15 text-[#8A6910]') }}">
                {{ ucfirst($vStatus) }}
            </span>
        </div>

        <!-- Avatar Upload Control -->
        <div class="flex flex-col gap-4 rounded-2xl border border-[#12355B]/10 bg-[#FBFAF7] p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-full bg-[#12355B] font-display text-lg font-extrabold text-white">
                    @if($avatarUrl)
                        <img id="account-form-avatar-img" src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-full w-full object-cover" />
                    @else
                        <img id="account-form-avatar-img" src="" alt="{{ $user->name }}" class="hidden h-full w-full object-cover" />
                        <span id="account-form-avatar-initials">{{ $initials }}</span>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#12355B]" for="profile-avatar">Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
                    <input
                        id="profile-avatar"
                        name="avatar"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="previewAccountAvatar(this)"
                        class="mt-1.5 w-full text-xs text-[#62758A]"
                    />
                </div>
            </div>
            @if(! empty($user->avatar_path))
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#D62828]/20 bg-[#FFF1F1] px-3 py-2 text-xs font-bold text-[#D62828]">
                    <input type="checkbox" name="remove_avatar" value="1" class="h-3.5 w-3.5 accent-[#D62828]" />
                    Hapus Foto
                </label>
            @endif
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

    <!-- Account Verification Card -->
    <section class="rounded-2xl border border-[#12355B]/10 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#12355B]/10 pb-4">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#D62828]">Keamanan &amp; Identitas</p>
                <h3 class="mt-0.5 font-display text-base font-bold text-[#12355B]">Verifikasi Akun Donatur</h3>
            </div>
            @if($vStatus === 'verified')
                <span class="rounded-full bg-[#16A34A]/10 px-3 py-1 text-xs font-extrabold text-[#16813d]">
                    ✓ Akun Terverifikasi
                </span>
            @elseif($vStatus === 'rejected')
                <span class="rounded-full bg-[#D62828]/10 px-3 py-1 text-xs font-extrabold text-[#D62828]">
                    Perlu Pengajuan Ulang
                </span>
            @elseif($hasVerificationDoc)
                <span class="rounded-full bg-[#D4A017]/15 px-3 py-1 text-xs font-extrabold text-[#8A6910]">
                    Sedang Ditinjau Admin
                </span>
            @else
                <span class="rounded-full bg-[#12355B]/10 px-3 py-1 text-xs font-extrabold text-[#62758A]">
                    Belum Terverifikasi
                </span>
            @endif
        </div>

        @if($vStatus === 'verified')
            <div class="mt-4 rounded-2xl border border-[#16A34A]/20 bg-[#EAF5EE] p-4 text-xs text-[#246B45]">
                <p class="font-extrabold">Identitas donatur Anda telah terverifikasi resmi.</p>
                <p class="mt-1">
                    Disetujui pada {{ $user->verified_at?->translatedFormat('d F Y, H:i') ?? optional($user->updated_at)->translatedFormat('d F Y') }}.
                    @if($user->verificationDocumentUrl())
                        <a href="{{ $user->verificationDocumentUrl() }}" target="_blank" rel="noopener" class="ml-1 font-bold underline">Lihat Dokumen</a>
                    @endif
                </p>
            </div>
        @else
            @if($vStatus === 'rejected' && $user->verification_note)
                <div class="mt-4 rounded-2xl border border-[#D62828]/20 bg-[#FFF1F1] p-4 text-xs text-[#D62828]">
                    <p class="font-extrabold">Catatan Admin:</p>
                    <p class="mt-1">{{ $user->verification_note }}</p>
                </div>
            @elseif($hasVerificationDoc && $vStatus === 'pending')
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D4A017]/25 bg-[#D4A017]/[0.08] p-4 text-xs text-[#8A6910]">
                    <div>
                        <p class="font-extrabold">Dokumen verifikasi sudah dikirim pada {{ $user->verification_requested_at?->translatedFormat('d M Y, H:i') ?? '-' }}.</p>
                        <p class="mt-0.5">Tim admin akan meninjau dokumen Anda segera. Anda juga dapat memperbarui berkas di bawah jika perlu.</p>
                    </div>
                    @if($user->verificationDocumentUrl())
                        <a href="{{ $user->verificationDocumentUrl() }}" target="_blank" rel="noopener" class="rounded-xl border border-[#8A6910]/30 bg-white px-3 py-1.5 text-xs font-bold text-[#8A6910] hover:bg-[#FBFAF7]">
                            Lihat Dokumen
                        </a>
                    @endif
                </div>
            @endif

            <form action="{{ route('account.verification.request') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#12355B]" for="verify-phone">Nomor WhatsApp Aktif</label>
                        <input
                            id="verify-phone"
                            name="phone"
                            type="text"
                            required
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="+62 812 xxxx xxxx"
                            class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs font-semibold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold text-[#12355B]" for="verify-document">Dokumen Identitas (KTP/SIM/Paspor, maks 4MB)</label>
                        <input
                            id="verify-document"
                            name="verification_document"
                            type="file"
                            required
                            accept=".jpg,.jpeg,.png,.webp,.pdf"
                            class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3 py-2 text-xs text-[#62758A]"
                        />
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold text-[#12355B]" for="verify-note">Catatan Tambahan (Opsional)</label>
                    <input
                        id="verify-note"
                        name="verification_note"
                        type="text"
                        value="{{ old('verification_note') }}"
                        placeholder="Contoh: Verifikasi akun donatur atas nama pribadi"
                        class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-3.5 py-2.5 text-xs text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                    />
                </div>
                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#D62828] px-5 py-2.5 text-xs font-bold text-white shadow transition hover:bg-[#b91e26]"
                    >
                        {{ $hasVerificationDoc ? 'Kirim Ulang Dokumen Verifikasi' : 'Ajukan Verifikasi Akun' }}
                    </button>
                </div>
            </form>
        @endif
    </section>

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

@push('scripts')
<script>
    window.previewAccountAvatar = function (input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const src = e.target.result;
            ['account-avatar-img', 'account-form-avatar-img'].forEach(function (id) {
                const img = document.getElementById(id);
                if (img) {
                    img.src = src;
                    img.classList.remove('hidden');
                }
            });
            ['account-avatar-initials', 'account-form-avatar-initials'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.add('hidden');
            });
        };
        reader.readAsDataURL(input.files[0]);
    };
</script>
@endpush
