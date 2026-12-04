@extends('layouts.donor', ['activeNav' => 'relawan'])

@section('title', 'Daftar Relawan — Bakti Merah Putih')

@section('content')
@php
    $selectedCampaignId = (string) old('campaign_id', request('campaign_id', ''));
    $selectedRole = (string) old('role', request('role', 'Umum'));
@endphp

<div class="space-y-6 pb-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#D62828]">Kerelawanan Lapangan</p>
            <h2 class="mt-1 font-display text-2xl font-extrabold text-[#12355B]">Formulir Pendaftaran Relawan</h2>
            <p class="mt-1 text-xs text-[#62758A]">
                Bergabunglah bersama tim lapangan Bakti Merah Putih untuk mendampingi penyaluran di berbagai wilayah.
            </p>
        </div>
        <a
            href="{{ route('user.relawan') }}"
            class="rounded-xl border border-[#12355B]/15 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
        >
            ← Riwayat Relawan
        </a>
    </div>

    <form action="/relawan/daftar" method="POST" class="space-y-5 rounded-3xl border border-[#12355B]/10 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#12355B]">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ auth()->user()->name }}"
                    readonly
                    class="w-full cursor-not-allowed rounded-xl border border-[#12355B]/10 bg-[#F1EEE8] px-4 py-3 text-xs font-semibold text-[#62758A] outline-none"
                />
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#12355B]">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ auth()->user()->email }}"
                    readonly
                    class="w-full cursor-not-allowed rounded-xl border border-[#12355B]/10 bg-[#F1EEE8] px-4 py-3 text-xs font-semibold text-[#62758A] outline-none"
                />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="relawan-phone">Nomor Telepon / WhatsApp</label>
                <input
                    id="relawan-phone"
                    type="tel"
                    name="phone"
                    required
                    value="{{ old('phone', auth()->user()->phone) }}"
                    placeholder="08xxxxxxxxxx"
                    class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-3 text-xs font-semibold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                />
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="roleSelect">Pilihan Peran Relawan</label>
                <select
                    id="roleSelect"
                    name="role"
                    class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-3 text-xs font-bold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
                >
                    @foreach(['Umum' => 'Relawan Umum', 'Pengajar' => 'Pengajar / Edukator', 'Medis' => 'Tim Medis', 'Logistik' => 'Tim Logistik & Dapur Umum'] as $roleVal => $roleLabel)
                        <option value="{{ $roleVal }}" {{ $selectedRole === $roleVal ? 'selected' : '' }}>
                            {{ $roleLabel }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="campaignSelect">Pilihan Kegiatan (Opsional)</label>
            <select
                id="campaignSelect"
                name="campaign_id"
                class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-3 text-xs font-bold text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
            >
                <option value="">Relawan Umum (Tidak terikat kegiatan khusus)</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}" {{ $selectedCampaignId === (string) $campaign->id ? 'selected' : '' }}>
                        {{ $campaign->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold text-[#12355B]" for="relawan-motivation">Motivasi Bergabung</label>
            <textarea
                id="relawan-motivation"
                name="motivation"
                rows="4"
                required
                placeholder="Ceritakan singkat motivasi dan pengalaman Anda..."
                class="w-full rounded-xl border border-[#12355B]/15 bg-[#FBFAF7] px-4 py-3 text-xs text-[#12355B] outline-none focus:border-[#D62828] focus:bg-white"
            >{{ old('motivation') }}</textarea>
        </div>

        <div class="flex justify-end border-t border-[#12355B]/10 pt-4">
            <button
                type="submit"
                class="rounded-xl bg-[#D62828] px-6 py-3 text-xs font-extrabold text-white shadow-lg shadow-[#D62828]/20 transition hover:bg-[#b91e26]"
            >
                Kirim Pendaftaran Relawan
            </button>
        </div>
    </form>
</div>
@endsection
