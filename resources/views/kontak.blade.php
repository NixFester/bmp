<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Kontak - Bakti Merah Putih</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN for rapid prototyping) -->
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
    </style>
</head>
<body>
    <div id="container">
        <div class="css-uwf2km css-fou3uo tailwind">
            <div class="min-h-screen bg-[#FBFAF7] text-[#1B1B1B] antialiased selection:bg-[#D62828] selection:text-white" style="font-family: Inter, sans-serif;">
                
                <header class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-transparent" style="height: 88px;">
                    <div class="absolute top-0 inset-x-0 h-[3px] transition-opacity duration-300 opacity-100" style="background: linear-gradient(90deg, rgb(214, 40, 40), rgb(214, 40, 40) 50%, rgb(255, 255, 255) 50%);"></div>
                    <div class="max-w-[1280px] mx-auto px-6 h-full flex items-center justify-between gap-6">
                        <a href="#" class="shrink-0 block">
                            <img src="/images/logo.webp" alt="Bakti Merah Putih" class="h-14 w-auto object-contain transition-opacity duration-300">
                        </a>
                        <nav class="hidden xl:flex items-center gap-0.5">
                            <button onclick="window.location.href='/'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Beranda
                            </button>
                            <button onclick="window.location.href='/tentang-kami'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Tentang Kami
                            </button>
                            <button onclick="window.location.href='/program'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Program
                            </button>
                            <button onclick="window.location.href='/donasi'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Donasi
                            </button>
                            <button onclick="window.location.href='/laporan'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Laporan
                            </button>
                            <button onclick="window.location.href='/artikel'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Artikel
                            </button>
                            <button onclick="window.location.href='/galeri'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Galeri
                            </button>
                            <button onclick="window.location.href='/relawan'" class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#5B5B5B] hover:text-[#12355B] text-white/80 hover:text-white">
                                Relawan
                            </button>
                            <button class="relative px-3 py-2 text-[13px] font-semibold transition-colors duration-150 text-[#D62828] text-white/80 hover:text-white">
                                Kontak
                                <span class="absolute left-1/2 -translate-x-1/2 -bottom-0.5 w-1.5 h-1.5 rounded-full bg-[#D62828]"></span>
                            </button>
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
        <a href="/" class="text-lg font-semibold {{ request()->is('/') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Beranda</a>
        <a href="/tentang-kami" class="text-lg font-semibold {{ request()->is('tentang-kami') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Tentang Kami</a>
        <a href="/program" class="text-lg font-semibold {{ request()->is('program*') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Program</a>
        <a href="/donasi" class="text-lg font-semibold {{ request()->is('donasi*') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Donasi</a>
        <a href="/laporan" class="text-lg font-semibold {{ request()->is('laporan*') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Laporan</a>
        <a href="/artikel" class="text-lg font-semibold {{ request()->is('artikel*') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Artikel</a>
        <a href="/galeri" class="text-lg font-semibold {{ request()->is('galeri') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Galeri</a>
        <a href="/relawan" class="text-lg font-semibold {{ request()->is('relawan*') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Relawan</a>
        <a href="/kontak" class="text-lg font-semibold {{ request()->is('kontak') ? 'text-[#D62828]' : 'text-[#1B1B1B]' }}">Kontak</a>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <a href="/register" class="flex items-center justify-center gap-2 w-full px-5 py-3 bg-[#D62828] text-white rounded-xl text-[15px] font-bold hover:bg-[#B91C1C] transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-plus w-4 h-4"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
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
                            <h1 class="text-4xl md:text-5xl font-extrabold mb-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">Hubungi Kami</h1>
                            <p class="text-white/80 max-w-2xl mx-auto text-lg leading-relaxed">Kami selalu terbuka untuk pertanyaan, saran, maupun inisiatif kolaborasi. Jangan ragu untuk meninggalkan pesan.</p>
                        </div>
                    </div>

                    <!-- Content Layout -->
                    <div class="max-w-[1280px] mx-auto px-6 -mt-20 relative z-20 pb-24">
                        <div class="grid lg:grid-cols-5 gap-8">
                            
                            <!-- Contact Info Cards -->
                            <div class="lg:col-span-2 flex flex-col gap-6">
                                <!-- Address Card -->
                                <div class="bg-white p-8 rounded-3xl shadow-lg shadow-black/5 border border-gray-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div class="w-14 h-14 shrink-0 rounded-full bg-red-50 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin w-6 h-6 text-[#D62828]"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-[#1B1B1B] mb-2" style="font-family: 'Plus Jakarta Sans', sans-serif;">Kantor Pusat</h3>
                                        <p class="text-gray-500 leading-relaxed text-sm"><a href="https://maps.app.goo.gl/bVA5qdGNFRjgWd2d9" target="_blank" class="hover:text-[#D62828] transition-colors">Jl. RS. Fatmawati Raya No.28 AA 1, RT.1/RW.5, Cipete Sel., Kec. Cilandak, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12420</a></p>
                                    </div>
                                </div>
                                
                                <!-- Phone Card -->
                                <div class="bg-white p-8 rounded-3xl shadow-lg shadow-black/5 border border-gray-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div class="w-14 h-14 shrink-0 rounded-full bg-red-50 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone w-6 h-6 text-[#D62828]"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-[#1B1B1B] mb-2" style="font-family: 'Plus Jakarta Sans', sans-serif;">WhatsApp &amp; Telepon Resmi</h3>
                                        <div class="space-y-1.5 text-sm">
                                            <p class="text-gray-600 font-semibold"><a href="https://wa.me/628561042026" target="_blank" rel="noopener" class="hover:text-[#D62828] transition-colors">0856-104-2026</a> <span class="text-xs font-normal text-gray-400">(Sekretariat &amp; Kolaborasi)</span></p>
                                            <p class="text-gray-600 font-semibold"><a href="https://wa.me/6285718041993" target="_blank" rel="noopener" class="hover:text-[#D62828] transition-colors">0857-1804-1993</a> <span class="text-xs font-normal text-gray-400">(Layanan Admin BMP)</span></p>
                                            <p class="text-xs text-gray-400 pt-1">Senin – Sabtu : 09.00 – 20.00 WIB</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Email Card -->
                                <div class="bg-white p-8 rounded-3xl shadow-lg shadow-black/5 border border-gray-100 flex items-start gap-6 hover:-translate-y-1 transition-transform">
                                    <div class="w-14 h-14 shrink-0 rounded-full bg-blue-50 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-6 h-6 text-[#12355B]"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-[#1B1B1B] mb-2" style="font-family: 'Plus Jakarta Sans', sans-serif;">Email Resmi &amp; Proposal</h3>
                                        <div class="space-y-1">
                                            <p class="text-gray-600 font-semibold break-all"><a href="mailto:adminbaktimerahputih@gmail.com" class="hover:text-[#D62828] transition-colors">adminbaktimerahputih@gmail.com</a></p>
                                            <p class="text-xs text-gray-400">Untuk pertanyaan umum, konfirmasi donasi, serta pengajuan proposal kolaborasi &amp; CSR.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Form -->
                            <div class="lg:col-span-3">
                                <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl shadow-black/5 border border-gray-100">
                                    <h2 class="text-2xl font-extrabold text-[#1B1B1B] mb-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">Kirim Pesan Langsung</h2>
                                    
                                    @if(session('contact_success'))
                                        <div class="bg-green-500/20 border border-green-500 text-[#1B1B1B] px-4 py-3 rounded-lg mb-6 text-sm font-medium">
                                            {{ session('contact_success') }}
                                        </div>
                                    @endif

                                    @if(session('contact_error'))
                                        <div class="bg-red-500/20 border border-red-500 text-[#1B1B1B] px-4 py-3 rounded-lg mb-6 text-sm font-medium">
                                            {{ session('contact_error') }}
                                        </div>
                                    @endif

                                    <form action="{{ route('kontak.send') }}" method="POST" class="space-y-6">
                                        @csrf
                                        <div class="grid md:grid-cols-2 gap-6">
                                            <!-- Name -->
                                            <div>
                                                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-[#D62828]">*</span></label>
                                                <input type="text" id="name" name="name" placeholder="John Doe" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#D62828]/20 focus:border-[#D62828] transition-colors text-sm font-medium" value="{{ old('name') }}" required>
                                            </div>
                                            <!-- Email -->
                                            <div>
                                                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email <span class="text-[#D62828]">*</span></label>
                                                <input type="email" id="email" name="email" placeholder="john@example.com" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#D62828]/20 focus:border-[#D62828] transition-colors text-sm font-medium" value="{{ old('email') }}" required>
                                            </div>
                                        </div>
                                        
                                        <!-- Subject -->
                                        <div>
                                            <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">Subjek Pesan <span class="text-[#D62828]">*</span></label>
                                            <select id="subject" name="subject" class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#D62828]/20 focus:border-[#D62828] transition-colors text-sm font-medium appearance-none" required>
                                                <option value="" disabled selected>Pilih Tujuan Pesan</option>
                                                <option value="pertanyaan">Pertanyaan Umum</option>
                                                <option value="kolaborasi">Kolaborasi & Kemitraan (CSR)</option>
                                                <option value="donasi">Konfirmasi Donasi</option>
                                                <option value="relawan">Pendaftaran Relawan</option>
                                                <option value="lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Message -->
                                        <div>
                                            <label for="message" class="block text-sm font-bold text-gray-700 mb-2">Isi Pesan <span class="text-[#D62828]">*</span></label>
                                            <textarea id="message" name="message" rows="5" placeholder="Tuliskan pesan, pertanyaan, atau penawaran Anda di sini..." class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#D62828]/20 focus:border-[#D62828] transition-colors text-sm font-medium resize-none" required></textarea>
                                        </div>
                                        
                                        <!-- Submit Button -->
                                        <button type="submit" class="w-full px-8 py-4 rounded-xl bg-[#D62828] hover:bg-[#B91C1C] text-white font-bold transition-all shadow-[0_8px_25px_-8px_rgba(214,40,40,0.6)] hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                            Kirim Pesan <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send w-4 h-4"><path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Panduan Kolaborasi & Persyaratan -->
                        <div class="mt-12 bg-white rounded-3xl p-8 md:p-10 shadow-xl shadow-black/5 border border-gray-100">
                            <div class="grid lg:grid-cols-2 gap-10 items-start">
                                <div>
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-red-50 text-[#D62828] text-[11px] font-extrabold uppercase tracking-wider mb-3">
                                        Panduan Kemitraan
                                    </span>
                                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#12355B] mb-4" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                        Kolaborasi Hubungi Kemana?
                                    </h2>
                                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                                        Yayasan Bakti Merah Putih (Non-Pemerintah) membuka ruang kolaborasi bagi perusahaan (CSR), komunitas, universitas, maupun mitra logistik dan media untuk memperluas manfaat program sosial di lapangan.
                                    </p>

                                    <div class="space-y-4">
                                        <div class="p-4 rounded-2xl bg-[#FFF1F1] border border-[#D62828]/20">
                                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#D62828]">1. Saluran Cepat WhatsApp Tim Kolaborasi</p>
                                            <p class="text-sm font-bold text-[#12355B] mt-1">0856-104-2026 / 0857-1804-1993</p>
                                            <p class="text-xs text-gray-600 mt-1">Konsultasi awal konsep kegiatan, ketersediaan lokasi binaan, dan jadwal tim lapangan.</p>
                                            <a href="https://wa.me/628561042026?text=Halo%20Tim%20Kolaborasi%20Yayasan%20Bakti%20Merah%20Putih%2C%20kami%20ingin%20berkolaborasi." target="_blank" rel="noopener" class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#D62828] hover:underline">
                                                Hubungi via WhatsApp →
                                            </a>
                                        </div>

                                        <div class="p-4 rounded-2xl bg-[#FBFAF7] border border-gray-200">
                                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#12355B]">2. Pengiriman Proposal Resmi via Email</p>
                                            <p class="text-sm font-bold text-[#12355B] mt-1">adminbaktimerahputih@gmail.com</p>
                                            <p class="text-xs text-gray-600 mt-1">Format subjek: <strong>[KOLABORASI] Nama Instansi — Nama Program</strong> (lampirkan PDF proposal &amp; profil mitra).</p>
                                        </div>

                                        <div class="p-4 rounded-2xl bg-[#FBFAF7] border border-gray-200">
                                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#12355B]">3. Audiensi di Sekretariat</p>
                                            <p class="text-xs text-gray-600 mt-1">Gedung Al Barkat, Jl. RS. Fatmawati Raya No.28 AA 1, Cipete Selatan, Jakarta Selatan (Senin–Sabtu, 09.00–20.00 WIB dengan perjanjian).</p>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#12355B]/10 text-[#12355B] text-[11px] font-extrabold uppercase tracking-wider mb-3">
                                        Persyaratan Kolaborasi
                                    </span>
                                    <h3 class="text-2xl font-extrabold text-[#12355B] mb-5" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                        Ketentuan Pengajuan Mitra
                                    </h3>
                                    <ol class="space-y-4">
                                        <li class="flex items-start gap-3">
                                            <span class="w-6 h-6 rounded-full bg-[#D62828] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                            <div class="text-sm text-gray-600">
                                                <strong class="text-[#12355B] block">Identitas &amp; Profil Resmi Mitra</strong>
                                                Profil perusahaan, komunitas, atau institusi beserta nama dan nomor kontak Penanggung Jawab (PIC).
                                            </div>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="w-6 h-6 rounded-full bg-[#D62828] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                            <div class="text-sm text-gray-600">
                                                <strong class="text-[#12355B] block">Proposal / Kerangka Acuan Kegiatan (TOR)</strong>
                                                Memuat tujuan kegiatan, bentuk dukungan (dana, logistik, layanan medis, atau relawan), target penerima manfaat, dan jadwal pelaksanaan.
                                            </div>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="w-6 h-6 rounded-full bg-[#D62828] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                            <div class="text-sm text-gray-600">
                                                <strong class="text-[#12355B] block">Murni Sosial, Non-Pemerintah &amp; Non-Politik</strong>
                                                Kolaborasi berorientasi pada manfaat kemanusiaan, bebas kampanye politik praktis, dan tidak bersifat komersial sepihak.
                                            </div>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="w-6 h-6 rounded-full bg-[#D62828] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                            <div class="text-sm text-gray-600">
                                                <strong class="text-[#12355B] block">Dokumentasi &amp; Pelaporan Transparan</strong>
                                                Kesepakatan publikasi dokumentasi lapangan serta laporan pertanggungjawaban bersama (atau MoU untuk program CSR).
                                            </div>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="w-6 h-6 rounded-full bg-[#D62828] text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">5</span>
                                            <div class="text-sm text-gray-600">
                                                <strong class="text-[#12355B] block">Waktu Pengajuan Minimal 14 Hari Kerja</strong>
                                                Pengajuan dikirim paling lambat 14 hari kerja sebelum acara berlangsung (kecuali aksi tanggap darurat bencana).
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div class="h-[400px] w-full bg-gray-200 relative">
                        <iframe src="https://maps.google.com/maps?q=Jl.+RS.+Fatmawati+Raya+No.28+AA+1,+RT.1%2FRW.5,+Cipete+Sel.,+Kec.+Cilandak,+Kota+Jakarta+Selatan,+Daerah+Khusus+Ibukota+Jakarta+12420&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="grayscale mix-blend-multiply opacity-80"></iframe>
                        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                             <div class="bg-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3 animate-bounce">
                                <div class="w-10 h-10 rounded-full bg-[#D62828] flex items-center justify-center text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin w-5 h-5"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-[#1B1B1B] text-sm">Bakti Merah Putih</h4>
                                    <p class="text-xs text-gray-500">Jakarta Selatan</p>
                                </div>
                             </div>
                        </div>
                    </div>
                </main>

                <footer class="relative bg-[#0D1F35] text-white pt-16 pb-8 overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-[3px]" style="background: linear-gradient(90deg, rgb(214, 40, 40), rgb(214, 40, 40) 50%, rgb(255, 255, 255) 50%);"></div>
                    <div class="max-w-[1280px] mx-auto px-6">
                        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-12 pb-12 border-b border-white/[0.08]">
                            <div>
                                <div class="mb-5">
                                    <img src="/images/logo.webp" alt="Bakti Merah Putih" class="h-14 w-auto object-contain">
                                </div>
                                <p class="text-white/50 text-[13px] leading-relaxed mb-6">Bergerak bersama untuk Indonesia yang lebih baik. Sejak 2015, kami telah menyentuh jutaan kehidupan di 28 provinsi.</p>
                                <div class="flex items-center gap-2.5">
                                    <a href="https://www.facebook.com/BaktiMerahPutih/" target="_blank" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-facebook w-4 h-4"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                                    <a href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv" target="_blank" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram w-4 h-4"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a>
                                    <button class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-twitter w-4 h-4"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg></button>
                                    <a href="https://youtube.com/@yayasanbaktimerahputih?si=2HPfET3fJpl2I-t2" target="_blank" class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-[#D62828] hover:-translate-y-0.5 flex items-center justify-center transition-all duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-youtube w-4 h-4"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path><path d="m10 15 5-3-5-3z"></path></svg></a>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Navigasi</h4>
                                <ul class="space-y-3">
                                    <li><a href="#" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Beranda</a></li>
                                    <li><a href="/tentang-kami" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Tentang Kami</a></li>
                                    <li><a href="#" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Program</a></li>
                                    <li><a href="#" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Donasi</a></li>
                                    <li><a href="/laporan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Laporan &amp; Keuangan</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Program</h4>
                                <ul class="space-y-3">
                                    <li><a href="/program/bakti-guru" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Guru</a></li>
                                    <li><a href="/program/bakti-pendidikan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Pendidikan</a></li>
                                    <li><a href="/program/bakti-lingkungan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Lingkungan</a></li>
                                    <li><a href="/program/bakti-kesehatan" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Kesehatan</a></li>
                                    <li><a href="/program/bakti-pangan-gizi" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Pangan &amp; Gizi</a></li>
                                    <li><a href="/program/bakti-bencana" class="text-white/55 text-[13px] font-medium hover:text-white transition-colors flex items-center gap-1.5 group"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right w-3 h-3 opacity-0 group-hover:opacity-100 -ml-4 group-hover:ml-0 transition-all"><path d="m9 18 6-6-6-6"></path></svg> Bakti Bencana</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-[11px] font-extrabold text-white/40 uppercase tracking-[0.22em] mb-5">Kontak</h4>
                                <ul class="space-y-4">
                                    <li class="flex items-start gap-3 text-white/55 text-[13px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin w-4 h-4 shrink-0 mt-0.5 text-white/30"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        <a href="https://maps.app.goo.gl/bVA5qdGNFRjgWd2d9" target="_blank" class="hover:text-white transition-colors">Jl. RS. Fatmawati Raya No.28 AA 1, RT.1/RW.5, Cipete Sel., Kec. Cilandak, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12420</a>
                                    </li>
                                    <li class="flex items-center gap-3 text-white/55 text-[13px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone w-4 h-4 text-white/30"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        0856-104-2026
                                    </li>
                                    <li class="flex items-center gap-3 text-white/55 text-[13px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-4 h-4 text-white/30"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                                        adminbaktimerahputih@gmail.com
                                    </li>
                                </ul>
                                <button class="mt-6 inline-flex items-center gap-2 px-4 py-2.5 bg-white/[0.08] hover:bg-white/[0.14] border border-white/10 rounded-full text-[13px] font-semibold transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download w-4 h-4 text-white/60"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg>
                                    <span class="text-white/70">Unduh Laporan 2025</span>
                                </button>
                            </div>
                        </div>
                        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-white/30 text-xs">© 2026 Yayasan Bakti Merah Putih. Seluruh hak cipta dilindungi undang-undang.</p>
                            <div class="flex items-center gap-4 text-white/30 text-xs">
                                <span class="flex items-center gap-4"><a href="#" class="hover:text-white/60 transition-colors">Kebijakan Privasi</a><span>·</span></span>
                                <span class="flex items-center gap-4"><a href="#" class="hover:text-white/60 transition-colors">Syarat &amp; Ketentuan</a><span>·</span></span>
                                <span class="flex items-center gap-4"><a href="/laporan" class="hover:text-white/60 transition-colors">Laporan Keuangan</a></span>
                            </div>
                        </div>
                    </div>
                </footer>

                <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40 sm:hidden">
                    <button onclick="window.location.href='/register'" class="flex items-center gap-2 px-7 py-4 bg-[#D62828] text-white rounded-full font-extrabold text-sm shadow-[0_18px_40px_-10px_rgba(214,40,40,0.8)] hover:scale-105 transition-transform active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-plus w-4 h-4"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg> Daftar Sekarang
                    </button>
                </div>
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
                    
                    if (mobileMenuBtn) {
                        mobileMenuBtn.style.color = '#1B1B1B';
                    }
                    
                    navLinks.forEach(link => {
                        link.classList.remove('text-white/80', 'hover:text-white');
                    });
                } else {
                    header.classList.add('bg-transparent');
                    header.classList.remove('bg-white', 'shadow-sm');
                    logo.src = '/images/logo.webp';
                    
                    if (mobileMenuBtn) {
                        mobileMenuBtn.style.color = 'white';
                    }
                    
                    navLinks.forEach(link => {
                        link.classList.add('text-white/80', 'hover:text-white');
                    });
                }
            });
        });
    </script>
<script>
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
