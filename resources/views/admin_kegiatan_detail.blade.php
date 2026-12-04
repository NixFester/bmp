@extends('layouts.admin')

@section('title', 'Detail Kegiatan')
@section('eyebrow', 'Operasional Program')
@section('heading', $campaign->name)

@section('header-actions')
    <a
        href="{{ route('admin.kegiatan') }}"
        class="rounded-xl border border-[#12355b]/15 bg-white px-3.5 py-2 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
    >
        ← Daftar Kegiatan
    </a>
@endsection

@section('content')
    @php
        $raised = (int) ($campaign->donations_sum_amount ?? 0);
        $target = max((int) ($campaign->nominal ?? 0), 1);
        $percent = min(100, (int) round(($raised / $target) * 100));
    @endphp

    <!-- Campaign Summary Card -->
    <section class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">
            @if($campaign->imageUrl())
                <img
                    src="{{ $campaign->imageUrl() }}"
                    alt="{{ $campaign->name }}"
                    class="h-44 w-full shrink-0 rounded-2xl border border-[#12355b]/10 object-cover lg:w-64"
                />
            @endif
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-[#12355b]/[0.07] px-2.5 py-1 text-[10px] font-bold text-[#12355b]">
                        {{ $campaign->category ?: 'Umum' }}
                    </span>
                    <span class="rounded-full {{ $campaign->status === 'Aktif' ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-[#d4a017]/[0.12] text-[#8a6910]' }} px-2.5 py-1 text-[10px] font-extrabold">
                        {{ $campaign->status }}
                    </span>
                </div>
                <h2 class="mt-3 font-display text-2xl font-extrabold">{{ $campaign->name }}</h2>
                <p class="mt-2 text-xs leading-6 text-[#62758a]">{{ $campaign->description ?: 'Belum ada deskripsi program.' }}</p>

                <div class="mt-5 grid gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-[#f8f8f7] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8192a3]">Dana Settled</p>
                        <p class="mt-1.5 font-display text-base font-extrabold text-[#d62828]">Rp {{ number_format($raised, 0, ',', '.') }}</p>
                        <p class="mt-0.5 text-[11px] text-[#8192a3]">{{ $percent }}% dari Rp {{ number_format($campaign->nominal, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#f8f8f7] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8192a3]">Lokasi</p>
                        <p class="mt-1.5 font-display text-base font-extrabold">{{ $campaign->location }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#f8f8f7] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8192a3]">Kuota Relawan</p>
                        <p class="mt-1.5 font-display text-base font-extrabold">{{ $campaign->volunteers->count() }} / {{ $campaign->volunteer_target }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#f8f8f7] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8192a3]">RFM Score</p>
                        <p class="mt-1.5 font-display text-base font-extrabold">{{ $campaign->rfm_score }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Volunteers Table -->
    <section class="mt-6 overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
        <div class="border-b border-[#12355b]/10 px-6 py-5">
            <h2 class="font-display text-lg font-extrabold">Daftar Relawan ({{ $campaign->volunteers->count() }})</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Kelola pendaftar relawan pada kegiatan ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-xs">
                <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Nama Relawan</th>
                        <th class="px-5 py-3.5 font-bold">Kontak</th>
                        <th class="px-5 py-3.5 font-bold">Peran &amp; Motivasi</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#12355b]/[0.08]">
                    @forelse($campaign->volunteers as $volunteer)
                        @php
                            $vParts = preg_split('/\s+/', trim((string) $volunteer->name)) ?: ['R'];
                            $vInitials = strtoupper(substr($vParts[0] ?? 'R', 0, 1) . substr($vParts[1] ?? '', 0, 1));
                        @endphp
                        <tr class="transition hover:bg-[#f8f8f7]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#12355b]/10 text-[11px] font-extrabold text-[#12355b]">
                                        {{ $vInitials }}
                                    </span>
                                    <span class="font-bold text-[#12355b]">{{ $volunteer->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-[#12355b]">{{ $volunteer->email }}</p>
                                <p class="mt-0.5 text-[11px] text-[#8192a3]">{{ $volunteer->phone ?: '-' }}</p>
                            </td>
                            <td class="max-w-xs px-5 py-4">
                                <p class="font-bold text-[#12355b]">{{ $volunteer->role }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-[#62758a]" title="{{ $volunteer->motivation }}">{{ $volunteer->motivation }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if($volunteer->status === 'Diterima')
                                    <span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Diterima</span>
                                @elseif($volunteer->status === 'Ditolak')
                                    <span class="rounded-full bg-[#d62828]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#d62828]">Ditolak</span>
                                @else
                                    <span class="rounded-full bg-[#d4a017]/[0.12] px-2.5 py-1 text-[10px] font-extrabold text-[#8a6910]">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($volunteer->status === 'Menunggu')
                                        <form action="{{ route('admin.relawan.update', $volunteer->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Diterima" />
                                            <button type="submit" class="rounded-lg bg-[#16a34a] px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-[#15803d]">
                                                Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.relawan.update', $volunteer->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Ditolak" />
                                            <button type="submit" class="rounded-lg border border-[#d4a017]/30 bg-[#d4a017]/10 px-2.5 py-1.5 text-[11px] font-bold text-[#8a6910] hover:bg-[#d4a017]/20">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.relawan.destroy', $volunteer->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data relawan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-[#d62828]/20 bg-[#fff1f1] px-2.5 py-1.5 text-[11px] font-bold text-[#d62828] hover:bg-[#d62828] hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-[#62758a]">
                                Belum ada relawan yang mendaftar pada kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
