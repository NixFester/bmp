@extends('layouts.donor', ['activeNav' => 'relawan'])

@section('title', 'Riwayat Relawan — Bakti Merah Putih')

@section('content')
<div class="space-y-6 pb-8">
    <div>
        <h2 class="font-display text-2xl font-extrabold text-[#12355B]">Riwayat Relawan</h2>
        <p class="mt-1 text-xs text-[#62758A]">
            Daftar kegiatan kerelawanan yang Anda ikuti bersama Bakti Merah Putih.
        </p>
    </div>

    <div class="space-y-4">
        @forelse($volunteers as $volunteer)
            @php
                $displayStatus = $volunteer->status;
                $statusClass = 'text-[#D4A017]';

                if ($volunteer->campaign && $volunteer->campaign->activity_date) {
                    $activityDate = \Carbon\Carbon::parse($volunteer->campaign->activity_date)->startOfDay();
                    if ($displayStatus === 'Menunggu' || $displayStatus === 'Aktif') {
                        if ($activityDate->isToday()) {
                            $displayStatus = 'Berlangsung';
                            $statusClass = 'text-blue-600';
                        } elseif ($activityDate->isPast()) {
                            $displayStatus = 'Selesai';
                            $statusClass = 'text-[#16A34A]';
                        }
                    }
                }

                if ($displayStatus === 'Berhasil' || $displayStatus === 'Selesai') {
                    $displayStatus = 'Selesai';
                    $statusClass = 'text-[#16A34A]';
                } elseif ($displayStatus === 'Hadir') {
                    $statusClass = 'text-[#16A34A]';
                }
            @endphp
            <article class="flex flex-col justify-between gap-4 rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                <div class="space-y-1">
                    <span class="inline-block rounded-md bg-[#F1EEE8] px-2.5 py-0.5 text-[10px] font-bold text-[#12355B]">
                        {{ $volunteer->campaign->category ?? 'Relawan' }}
                    </span>
                    <h3 class="font-display text-base font-bold text-[#12355B]">
                        {{ $volunteer->campaign->name ?? 'Program Kebaikan' }}
                    </h3>
                    <p class="text-xs text-[#62758A]">
                        @if($volunteer->campaign && $volunteer->campaign->activity_date)
                            {{ \Carbon\Carbon::parse($volunteer->campaign->activity_date)->translatedFormat('d F Y') }}
                        @else
                            Daftar: {{ $volunteer->created_at->translatedFormat('d F Y') }}
                        @endif
                        • Peran: {{ $volunteer->role }}
                    </p>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-[#12355B]/10 pt-3 sm:flex-col sm:items-end sm:border-0 sm:pt-0">
                    <div class="flex flex-col gap-1 sm:items-end">
                        <span class="font-display text-base font-extrabold text-[#D62828]">{{ $volunteer->role }}</span>
                        <span class="inline-flex items-center gap-1 text-xs font-bold {{ $statusClass }}">
                            @if($displayStatus === 'Selesai' || $displayStatus === 'Hadir')
                                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            @endif
                            {{ $displayStatus }}
                        </span>
                    </div>

                    @if($volunteer->status === 'Hadir')
                        <button
                            type="button"
                            disabled
                            class="inline-flex cursor-default items-center justify-center rounded-xl border border-[#16A34A]/20 bg-[#16A34A]/10 px-4 py-2 text-xs font-bold text-[#16813d]"
                        >
                            ✓ Hadir
                        </button>
                    @elseif($displayStatus === 'Berlangsung' || $displayStatus === 'Selesai')
                        <form action="{{ route('user.relawan.konfirmasi', $volunteer->id) }}" method="POST" hx-post="{{ route('user.relawan.konfirmasi', $volunteer->id) }}" hx-target="this" hx-swap="outerHTML">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[#12355B] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#102A47] active:scale-95"
                            >
                                Konfirmasi Kehadiran
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-[#12355B]/10 bg-white p-10 text-center shadow-sm">
                <p class="text-sm font-semibold text-[#62758A]">Anda belum memiliki riwayat kegiatan relawan.</p>
                <a
                    href="{{ route('explore') }}"
                    hx-get="{{ route('explore') }}"
                    hx-push-url="true"
                    hx-target="body"
                    hx-swap="outerHTML transition:true"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#D62828] px-5 py-2.5 text-xs font-bold text-white shadow transition hover:bg-[#b91e26]"
                >
                    Jelajah Program Relawan
                </a>
            </div>
        @endforelse
    </div>

    @if($volunteers->hasPages())
        <div class="pt-2">
            {{ $volunteers->links() }}
        </div>
    @endif
</div>
@endsection
