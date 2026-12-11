<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Galeri Foto &amp; Video - Yayasan Bakti Merah Putih</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#D62828',
                        secondary: '#12355B'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        .css-uwf2km {position: relative; flex: 1 0 0; display: flex; flex-direction: column;}
        .css-fou3uo {min-height: 100vh; width: 100%;}
        dialog.bmp-dialog:modal { overscroll-behavior: contain; }
        dialog.bmp-dialog::backdrop {
            background-color: rgba(16, 42, 71, 0.78);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }
    </style>
</head>
<body>
    <div id="container">
        <div class="css-uwf2km css-fou3uo tailwind">
            <div class="min-h-screen bg-[#FBFAF7] text-[#1B1B1B] antialiased selection:bg-[#D62828] selection:text-white" style="font-family: Inter, sans-serif;">

                <header class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-transparent" style="height: 88px;">
                    <div class="absolute top-0 inset-x-0 h-[3px] transition-opacity duration-300 opacity-100" style="background: linear-gradient(90deg, rgb(214, 40, 40), rgb(214, 40, 40) 50%, rgb(255, 255, 255) 50%);"></div>
                    <div class="max-w-[1280px] mx-auto px-6 h-full flex items-center justify-between gap-6">
                        <a href="/" class="shrink-0 block">
                            <img src="/images/logo.webp" alt="Bakti Merah Putih" class="h-14 w-auto object-contain transition-opacity duration-300">
                        </a>
                        <nav class="hidden xl:flex items-center gap-0.5">
                            <button onclick="window.location.href='/'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Beranda</button>
                            <button onclick="window.location.href='/tentang-kami'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Tentang Kami</button>
                            <button onclick="window.location.href='/program'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Program</button>
                            <button onclick="window.location.href='/donasi'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Donasi</button>
                            <button onclick="window.location.href='/laporan'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Laporan</button>
                            <button onclick="window.location.href='/artikel'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Artikel</button>
                            <button class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#D62828] text-white/80 hover:text-white">
                                Galeri
                                <span class="absolute left-1/2 -translate-x-1/2 -bottom-0.5 w-1.5 h-1.5 rounded-full bg-[#D62828]"></span>
                            </button>
                            <button onclick="window.location.href='/relawan'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Relawan</button>
                            <button onclick="window.location.href='/kontak'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">Kontak</button>
                        </nav>
                        <div class="flex items-center gap-3">
                            <button class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 bg-[#D62828] text-white rounded-full text-[13px] font-bold hover:bg-[#B91C1C] transition-all duration-200 shadow-[0_8px_20px_-8px_rgba(214,40,40,0.7)] hover:shadow-[0_10px_26px_-8px_rgba(214,40,40,0.85)] hover:-translate-y-0.5" onclick="window.location.href='/register'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-plus w-4 h-4 shrink-0"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                                Daftar Sekarang
                            </button>
                            <button onclick="toggleMobileMenu()" class="xl:hidden p-2.5 rounded-xl hover:bg-black/5 transition-colors" style="color: white;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu w-5 h-5"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
                            </button>
                        </div>
                    </div>
                </header>

                <!-- Mobile Menu -->
                <div id="mobileMenu" class="fixed inset-0 z-[100] bg-white hidden flex-col">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <a href="/" class="shrink-0 block">
                            <img src="/images/logo2.webp" alt="Bakti Merah Putih" class="h-14 w-auto object-contain">
                        </a>
                        <button onclick="toggleMobileMenu()" class="p-2.5 rounded-xl hover:bg-black/5 transition-colors text-[#1B1B1B]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <nav class="flex flex-col p-6 gap-4 overflow-y-auto">
                        <a href="/" class="text-lg font-semibold text-[#1B1B1B]">Beranda</a>
                        <a href="/tentang-kami" class="text-lg font-semibold text-[#1B1B1B]">Tentang Kami</a>
                        <a href="/program" class="text-lg font-semibold text-[#1B1B1B]">Program</a>
                        <a href="/donasi" class="text-lg font-semibold text-[#1B1B1B]">Donasi</a>
                        <a href="/laporan" class="text-lg font-semibold text-[#1B1B1B]">Laporan</a>
                        <a href="/artikel" class="text-lg font-semibold text-[#1B1B1B]">Artikel</a>
                        <a href="/galeri" class="text-lg font-semibold text-[#D62828]">Galeri</a>
                        <a href="/relawan" class="text-lg font-semibold text-[#1B1B1B]">Relawan</a>
                        <a href="/kontak" class="text-lg font-semibold text-[#1B1B1B]">Kontak</a>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <a href="/register" class="flex items-center justify-center gap-2 w-full px-5 py-3 bg-[#D62828] text-white rounded-xl text-[15px] font-bold hover:bg-[#B91C1C] transition-all">
                                Daftar Sekarang
                            </a>
                        </div>
                    </nav>
                </div>

                <main class="min-h-screen bg-[#FBFAF7]">
                    <!-- Page Header -->
                    <div class="bg-[#12355B] text-white pt-[140px] pb-32 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
                        <div class="max-w-[1280px] mx-auto px-6 relative z-10 text-center">
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 text-[#F4AAAA] text-xs font-bold uppercase tracking-widest mb-4">
                                Dokumentasi Foto &amp; Video YouTube Resmi
                            </span>
                            <h1 class="text-4xl md:text-5xl font-extrabold mb-5" style="font-family: 'Plus Jakarta Sans', sans-serif;">Galeri Kegiatan BMP</h1>
                            <p class="text-white/80 max-w-2xl mx-auto text-lg leading-relaxed">Jejak langkah kebaikan dari lapangan serta tayangan resmi kanal YouTube <strong>@yayasanbaktimerahputih</strong> dan Instagram <strong>@baktimerahputih</strong>.</p>
                            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                                <a href="https://youtube.com/@yayasanbaktimerahputih?si=2HPfET3fJpl2I-t2" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-[#D62828] px-5 py-2.5 text-xs font-bold text-white shadow-lg transition hover:bg-[#B91C1C]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg>
                                    Kanal YouTube @yayasanbaktimerahputih
                                </a>
                                <a href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-5 py-2.5 text-xs font-bold text-white backdrop-blur transition hover:bg-white/20">
                                    Instagram @baktimerahputih
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Content Layout -->
                    <div class="max-w-[1280px] mx-auto px-6 -mt-16 relative z-20 pb-24">
                        <!-- Filter Bar: Media Type & Categories -->
                        <div class="bg-white rounded-3xl p-5 md:p-6 shadow-lg border border-gray-100 mb-10 space-y-4">
                            <div class="flex flex-wrap items-center justify-center gap-2.5 pb-4 border-b border-gray-100">
                                <button type="button" data-media-filter="semua" class="media-filter-btn active px-5 py-2 rounded-full bg-[#12355B] text-white font-bold text-xs shadow-sm transition-all">Semua Media</button>
                                <button type="button" data-media-filter="photo" class="media-filter-btn px-5 py-2 rounded-full bg-[#FBFAF7] text-[#12355B] font-bold text-xs border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Foto Lapangan</button>
                                <button type="button" data-media-filter="video" class="media-filter-btn px-5 py-2 rounded-full bg-[#FBFAF7] text-[#12355B] font-bold text-xs border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Video YouTube</button>
                            </div>
                            <div class="flex flex-wrap items-center justify-center gap-2.5">
                                <button type="button" data-filter="semua" class="filter-btn active px-5 py-2 rounded-full bg-[#D62828] text-white font-bold text-xs shadow-md transition-all">Semua Kategori</button>
                                <button type="button" data-filter="pendidikan" class="filter-btn px-5 py-2 rounded-full bg-white text-gray-600 font-semibold text-xs shadow-sm border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Pendidikan</button>
                                <button type="button" data-filter="kesehatan" class="filter-btn px-5 py-2 rounded-full bg-white text-gray-600 font-semibold text-xs shadow-sm border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Kesehatan</button>
                                <button type="button" data-filter="sosial & kemanusiaan" class="filter-btn px-5 py-2 rounded-full bg-white text-gray-600 font-semibold text-xs shadow-sm border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Sosial &amp; Kemanusiaan</button>
                                <button type="button" data-filter="lingkungan" class="filter-btn px-5 py-2 rounded-full bg-white text-gray-600 font-semibold text-xs shadow-sm border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Lingkungan</button>
                                <button type="button" data-filter="fasilitas ibadah" class="filter-btn px-5 py-2 rounded-full bg-white text-gray-600 font-semibold text-xs shadow-sm border border-gray-200 hover:border-[#D62828] hover:text-[#D62828] transition-all">Fasilitas Ibadah</button>
                            </div>
                        </div>

                        <!-- Grid Gallery -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-16" id="gallery-container">
                            @forelse($galleries as $gallery)
                                @php
                                    $isVideo = $gallery->isVideo();
                                    $embedUrl = $gallery->youtubeEmbedUrl();
                                    $thumbUrl = $gallery->thumbnailUrl();
                                @endphp
                                <button
                                    type="button"
                                    data-category="{{ strtolower($gallery->category) }}"
                                    data-media-type="{{ $isVideo ? 'video' : 'photo' }}"
                                    data-title="{{ $gallery->title }}"
                                    data-category-label="{{ $gallery->category }}"
                                    data-description="{{ $gallery->description ?? '' }}"
                                    data-thumb="{{ $thumbUrl }}"
                                    data-embed="{{ $embedUrl ?? '' }}"
                                    data-youtube="{{ $gallery->youtube_url ?? '' }}"
                                    onclick="openGalleryModal(this)"
                                    class="gallery-item group relative rounded-2xl overflow-hidden cursor-pointer bg-white text-left shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 flex flex-col"
                                >
                                    <div class="relative h-60 md:h-64 w-full overflow-hidden bg-[#EAE4DA]">
                                        <img src="{{ $thumbUrl }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $gallery->title }}" loading="lazy">
                                        <span class="absolute top-3 left-3 rounded-full {{ $isVideo ? 'bg-[#D62828] text-white' : 'bg-white/95 text-[#12355B]' }} px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider shadow">
                                            {{ $isVideo ? 'Video YouTube' : 'Foto' }}
                                        </span>
                                        @if($isVideo)
                                            <span class="absolute inset-0 grid place-items-center bg-black/25 group-hover:bg-black/35 transition-colors">
                                                <span class="grid h-14 w-14 place-items-center rounded-full bg-[#D62828] text-white shadow-xl group-hover:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                                </span>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-5 flex-1 flex flex-col justify-between w-full">
                                        <div>
                                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#D62828]">{{ $gallery->category }}</span>
                                            <h3 class="mt-1.5 text-[#12355B] font-bold text-base leading-snug group-hover:text-[#D62828] transition-colors">{{ $gallery->title }}</h3>
                                            @if($gallery->description)
                                                <p class="mt-2 text-gray-500 text-xs leading-relaxed line-clamp-2">{{ $gallery->description }}</p>
                                            @endif
                                        </div>
                                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-[#12355B]">
                                            <span>{{ $isVideo ? 'Putar Video YouTube' : 'Perbesar Foto' }}</span>
                                            <span class="text-[#D62828]">→</span>
                                        </div>
                                    </div>
                                </button>
                            @empty
                                <div class="col-span-full py-12 text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path></svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-700 mb-2 font-heading">Belum ada item galeri</h3>
                                    <p class="text-gray-500 max-w-md mx-auto">Nantikan pembaruan dokumentasi foto dan video kegiatan kami di sini.</p>
                                </div>
                            @endforelse
                        </div>

                        @if($galleries->hasPages())
                            <div class="mb-16">
                                {{ $galleries->links() }}
                            </div>
                        @endif
                    </div>
                </main>

                <!-- Native Lightbox & YouTube Video Dialog -->
                <dialog id="galeri-media-dialog" closedby="any" aria-labelledby="galeri-dialog-title" class="bmp-dialog m-auto w-[min(94vw,880px)] overflow-hidden rounded-3xl bg-[#0D1F35] p-0 text-white shadow-2xl">
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4 sm:px-6">
                        <div class="min-w-0">
                            <p id="galeri-dialog-category" class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#F4AAAA]">Galeri</p>
                            <h1 id="galeri-dialog-title" class="mt-0.5 truncate font-heading text-base font-extrabold text-white sm:text-lg">Dokumentasi Kegiatan</h1>
                        </div>
                        <form method="dialog">
                            <button type="submit" autofocus aria-label="Tutup galeri" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/10 text-white transition hover:bg-[#D62828]">
                                ✕
                            </button>
                        </form>
                    </div>
                    <div class="bg-black">
                        <img id="galeri-dialog-img" src="" alt="" class="hidden max-h-[72vh] w-full object-contain">
                        <div id="galeri-dialog-video-wrap" class="hidden aspect-video w-full">
                            <iframe id="galeri-dialog-iframe" class="w-full h-full" src="" title="Video YouTube Bakti Merah Putih" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-xs text-white/80 sm:px-6">
                        <p id="galeri-dialog-desc" class="max-w-xl leading-5"></p>
                        <a id="galeri-dialog-yt-link" href="#" target="_blank" rel="noopener" class="hidden shrink-0 rounded-full bg-[#D62828] px-4 py-2 text-[11px] font-bold text-white transition hover:bg-[#B91C1C]">
                            Buka di YouTube ↗
                        </a>
                    </div>
                </dialog>

                <footer class="relative bg-[#0D1F35] text-white pt-16 pb-8 overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-[3px]" style="background: linear-gradient(90deg, rgb(214, 40, 40), rgb(214, 40, 40) 50%, rgb(255, 255, 255) 50%);"></div>
                    <div class="max-w-[1280px] mx-auto px-6">
                        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-12 pb-12 border-b border-white/[0.08]">
                            <div>
                                <div class="mb-5">
                                    <img src="/images/logo.webp" alt="Bakti Merah Putih" class="h-14 w-auto object-contain">
                                </div>
                                <p class="text-white/50 text-[13px] leading-relaxed mb-6">Yayasan sosial non-pemerintah dan independen untuk kemanusiaan, pendidikan, kesehatan, dan lingkungan Indonesia.</p>
                                <div class="flex items-center gap-2.5">
                                    <a href="https://www.facebook.com/BaktiMerahPutih/" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-facebook w-4 h-4"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                                    <a href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram w-4 h-4"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a>
                                    <a href="https://youtube.com/@yayasanbaktimerahputih?si=2HPfET3fJpl2I-t2" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-youtube w-4 h-4"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path><path d="m10 15 5-3-5-3z"></path></svg></a>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Navigasi</h4>
                                <ul class="space-y-3">
                                    <li><a href="/" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Beranda</a></li>
                                    <li><a href="/tentang-kami" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Tentang &amp; Struktur Yayasan</a></li>
                                    <li><a href="/program" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Program</a></li>
                                    <li><a href="/donasi" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Donasi</a></li>
                                    <li><a href="/laporan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Laporan &amp; Legalitas</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Program</h4>
                                <ul class="space-y-3">
                                    <li><a href="/program/bakti-guru" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Guru</a></li>
                                    <li><a href="/program/bakti-pendidikan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Pendidikan</a></li>
                                    <li><a href="/program/bakti-lingkungan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Lingkungan</a></li>
                                    <li><a href="/program/bakti-kesehatan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Kesehatan</a></li>
                                    <li><a href="/program/bakti-pangan-gizi" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Pangan &amp; Gizi</a></li>
                                    <li><a href="/program/bakti-bencana" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors">Bakti Bencana</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Kontak</h4>
                                <ul class="space-y-4">
                                    <li class="flex items-start gap-3 text-white/55 text-[13px]">
                                        <a href="https://maps.app.goo.gl/bVA5qdGNFRjgWd2d9" target="_blank" rel="noopener" class="hover:text-white transition-colors">Jl. RS. Fatmawati Raya No.28 AA 1, RT.1/RW.5, Cipete Sel., Kec. Cilandak, Kota Jakarta Selatan 12420</a>
                                    </li>
                                    <li class="text-white/55 text-[13px]">0856-104-2026</li>
                                    <li class="text-white/55 text-[13px]">adminbaktimerahputih@gmail.com</li>
                                </ul>
                            </div>
                        </div>
                        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-white/30 text-xs">© 2026 Yayasan Bakti Merah Putih. Lembaga sosial non-pemerintah independen.</p>
                            <div class="flex items-center gap-4 text-white/30 text-xs">
                                <a href="/privasi" class="hover:text-white/60 transition-colors">Kebijakan Privasi</a>
                                <span>·</span>
                                <a href="/laporan" class="hover:text-white/60 transition-colors">Laporan &amp; Legalitas</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('header');
            const logo = document.querySelector('header img');
            const navLinks = document.querySelectorAll('header nav button');
            const mobileMenuBtn = document.querySelector('header .xl\\:hidden');

            window.addEventListener('scroll', function() {
                if (window.scrollY > 20) {
                    header.classList.remove('bg-transparent');
                    header.classList.add('bg-white', 'shadow-sm');
                    logo.src = '/images/logo2.webp';
                    if (mobileMenuBtn) mobileMenuBtn.style.color = '#1B1B1B';
                    navLinks.forEach(link => link.classList.remove('text-white/80', 'hover:text-white'));
                } else {
                    header.classList.add('bg-transparent');
                    header.classList.remove('bg-white', 'shadow-sm');
                    logo.src = '/images/logo.webp';
                    if (mobileMenuBtn) mobileMenuBtn.style.color = 'white';
                    navLinks.forEach(link => link.classList.add('text-white/80', 'hover:text-white'));
                }
            });

            let currentMediaFilter = 'semua';
            let currentCategoryFilter = 'semua';
            const mediaFilterBtns = document.querySelectorAll('.media-filter-btn');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');

            function applyGalleryFilters() {
                galleryItems.forEach(item => {
                    const catMatch = currentCategoryFilter === 'semua' || item.getAttribute('data-category') === currentCategoryFilter;
                    const mediaMatch = currentMediaFilter === 'semua' || item.getAttribute('data-media-type') === currentMediaFilter;
                    item.style.display = (catMatch && mediaMatch) ? 'flex' : 'none';
                });
            }

            mediaFilterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    mediaFilterBtns.forEach(b => {
                        b.classList.remove('bg-[#12355B]', 'text-white', 'active');
                        b.classList.add('bg-[#FBFAF7]', 'text-[#12355B]', 'border', 'border-gray-200');
                    });
                    btn.classList.add('bg-[#12355B]', 'text-white', 'active');
                    btn.classList.remove('bg-[#FBFAF7]', 'text-[#12355B]', 'border', 'border-gray-200');
                    currentMediaFilter = btn.getAttribute('data-media-filter');
                    applyGalleryFilters();
                });
            });

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-[#D62828]', 'text-white', 'shadow-md', 'active');
                        b.classList.add('bg-white', 'text-gray-600', 'shadow-sm', 'border', 'border-gray-200');
                    });
                    btn.classList.add('bg-[#D62828]', 'text-white', 'shadow-md', 'active');
                    btn.classList.remove('bg-white', 'text-gray-600', 'shadow-sm', 'border', 'border-gray-200');
                    currentCategoryFilter = btn.getAttribute('data-filter');
                    applyGalleryFilters();
                });
            });

            const dialog = document.getElementById('galeri-media-dialog');
            const iframe = document.getElementById('galeri-dialog-iframe');
            if (dialog) {
                dialog.addEventListener('close', () => {
                    if (iframe) iframe.src = '';
                    dialog.returnValue = '';
                });
                if (!('closedBy' in HTMLDialogElement.prototype)) {
                    dialog.addEventListener('click', (event) => {
                        if (event.target !== dialog) return;
                        const rect = dialog.getBoundingClientRect();
                        const inside = rect.top <= event.clientY && event.clientY <= rect.top + rect.height
                            && rect.left <= event.clientX && event.clientX <= rect.left + rect.width;
                        if (!inside) dialog.close();
                    });
                }
            }
        });

        function openGalleryModal(el) {
            const dialog = document.getElementById('galeri-media-dialog');
            if (!dialog) return;

            const type = el.getAttribute('data-media-type');
            const title = el.getAttribute('data-title') || '';
            const cat = el.getAttribute('data-category-label') || 'Galeri';
            const desc = el.getAttribute('data-description') || '';
            const thumb = el.getAttribute('data-thumb') || '';
            const embed = el.getAttribute('data-embed') || '';
            const ytUrl = el.getAttribute('data-youtube') || '';

            document.getElementById('galeri-dialog-title').textContent = title;
            document.getElementById('galeri-dialog-category').textContent = cat;
            document.getElementById('galeri-dialog-desc').textContent = desc;

            const img = document.getElementById('galeri-dialog-img');
            const videoWrap = document.getElementById('galeri-dialog-video-wrap');
            const iframe = document.getElementById('galeri-dialog-iframe');
            const ytLink = document.getElementById('galeri-dialog-yt-link');

            if (type === 'video' && embed) {
                img.classList.add('hidden');
                videoWrap.classList.remove('hidden');
                iframe.src = embed + '&autoplay=1';
                if (ytUrl) {
                    ytLink.href = ytUrl;
                    ytLink.classList.remove('hidden');
                }
            } else {
                videoWrap.classList.add('hidden');
                iframe.src = '';
                ytLink.classList.add('hidden');
                img.src = thumb;
                img.alt = title;
                img.classList.remove('hidden');
            }

            dialog.showModal();
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                menu.classList.add('flex');
                document.body.style.overflow = 'hidden';
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }
    </script>
</body>
</html>
