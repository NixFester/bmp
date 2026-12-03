<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Bakti Merah Putih</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#FBFAF7] antialiased">
    <main class="min-h-screen bg-[#FBFAF7] text-[#12355B] selection:bg-[#D62828] selection:text-white lg:grid lg:grid-cols-[1.1fr_.9fr]">
        <section class="relative hidden min-h-screen overflow-hidden bg-[#12355B] lg:block">
            <img
                alt="Relawan Bakti Merah Putih bersama penerima manfaat"
                class="absolute inset-0 h-full w-full object-cover opacity-60"
                src="{{ asset('assets/program-sosial.jpeg') }}"
            />
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(18,53,91,.9)_0%,rgba(18,53,91,.75)_60%,rgba(18,53,91,.95)_100%)]"></div>
            <div class="relative flex min-h-screen flex-col justify-between p-12 text-white">
                <a class="w-fit" href="{{ url('/') }}">
                    <img
                        alt="Bakti Merah Putih"
                        class="h-auto w-[110px] object-contain"
                        src="{{ asset('assets/logo-bmp-white.png') }}"
                    />
                </a>
                <div class="max-w-xl">
                    <span class="inline-block rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[.2em] text-[#F4AAAA]">
                        Portal Resmi Donatur
                    </span>
                    <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.1] tracking-[-.035em] xl:text-5xl">
                        Kebaikan yang Anda mulai hari ini, mewujudkan jutaan senyum.
                    </h1>
                    <p class="mt-5 text-base leading-7 text-white/80">
                        Pantau laporan penyaluran 5 program utama, unduh bukti donasi resmi,
                        serta terhubung dengan komunitas donatur di seluruh Indonesia.
                    </p>
                    <div class="mt-8 flex items-center gap-6 border-t border-white/15 pt-6 text-xs text-white/70">
                        <div class="flex items-center gap-2">
                            <svg aria-hidden="true" class="text-[#16A34A]" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>Terverifikasi Kemenkumham &amp; Dinsos</span>
                        </div>
                        <span>•</span>
                        <span>Laporan Transparan Real-Time</span>
                    </div>
                </div>
                <p class="text-xs text-white/50">
                    © 2026 Yayasan Bakti Merah Putih. Seluruh Hak Cipta Dilindungi.
                </p>
            </div>
        </section>

        <section class="mx-auto flex min-h-screen w-full max-w-[500px] flex-col justify-between px-6 py-8 sm:px-10 lg:max-w-none lg:justify-center lg:px-16">
            <div>
                <div class="mb-8 flex items-center justify-between">
                    <a
                        class="inline-flex items-center gap-2 text-xs font-bold text-[#62758A] transition hover:text-[#D62828]"
                        href="{{ url('/') }}"
                    >
                        <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                            <path d="M19 12H5" />
                            <path d="m10 7-5 5 5 5" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                    <a class="lg:hidden" href="{{ url('/') }}">
                        <img
                            alt="Bakti Merah Putih"
                            class="h-auto w-[92px]"
                            src="{{ asset('assets/logo-bmp.png') }}"
                        />
                    </a>
                </div>

                <div class="mx-auto max-w-md lg:mx-0">
                    <span class="text-[11px] font-extrabold uppercase tracking-[.2em] text-[#D62828]">
                        Portal Donatur
                    </span>
                    <h2 class="mt-2 font-display text-3xl font-extrabold tracking-[-.035em]">
                        Selamat Datang Kembali
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-[#62758A]">
                        Masuk untuk mengakses dashboard laporan dan mengelola riwayat bantuan Anda.
                    </p>

                    <div class="mt-6">
                        <a
                            class="flex w-full items-center justify-center gap-3 rounded-2xl border border-[#12355B]/15 bg-white py-3.5 text-xs font-bold shadow-sm transition hover:bg-[#F1EEE8] active:scale-[0.99]"
                            href="{{ route('google.login') }}"
                        >
                            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09Z" fill="#4285F4" />
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z" fill="#34A853" />
                                <path d="M5.84 14.09A6.6 6.6 0 0 1 5.49 12c0-.73.13-1.43.35-2.09V7.06H2.18A11 11 0 0 0 1 12c0 1.78.43 3.45 1.18 4.94l2.85-2.22.81-.63Z" fill="#FBBC05" />
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52Z" fill="#EA4335" />
                            </svg>
                            Masuk dengan Google
                        </a>
                        <div class="relative my-6 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-[#12355B]/10"></div>
                            </div>
                            <span class="relative bg-[#FBFAF7] px-3 text-[10px] font-extrabold uppercase tracking-wider text-[#8192A3]">
                                atau via email
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('login') }}" class="space-y-4" method="POST">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-bold" for="email">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <svg aria-hidden="true" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8192A3]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                    <rect height="14" rx="2" width="18" x="3" y="5" />
                                    <path d="m4 7 8 6 8-6" />
                                </svg>
                                <input
                                    class="w-full rounded-xl border border-[#12355B]/15 bg-white py-3 pl-10 pr-4 text-xs outline-none focus:border-[#D62828] focus:ring-1 focus:ring-[#D62828]"
                                    id="email"
                                    name="email"
                                    placeholder="nama@email.com"
                                    required
                                    type="email"
                                    value="{{ old('email') }}"
                                />
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs font-medium text-[#D62828]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-bold" for="password">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <svg aria-hidden="true" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#8192A3]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                    <rect height="11" rx="2" width="14" x="5" y="10" />
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
                                </svg>
                                <input
                                    class="w-full rounded-xl border border-[#12355B]/15 bg-white py-3 pl-10 pr-10 text-xs outline-none focus:border-[#D62828] focus:ring-1 focus:ring-[#D62828]"
                                    id="password"
                                    name="password"
                                    placeholder="••••••••"
                                    required
                                    type="password"
                                />
                                <button
                                    aria-label="Tampilkan kata sandi"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#8192A3] hover:text-[#12355B]"
                                    onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
                                    type="button"
                                >
                                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs font-medium text-[#D62828]">{{ $message }}</p>
                            @enderror
                        </div>
                        <button
                            class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-[#D62828] py-3.5 text-xs font-bold text-white shadow transition hover:bg-[#b91e26] active:scale-[0.99]"
                            type="submit"
                        >
                            Masuk ke Portal
                            <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                <path d="M5 12h14" />
                                <path d="m14 7 5 5-5 5" />
                            </svg>
                        </button>
                    </form>

                    <div class="mt-6 text-center text-xs text-[#62758A]">
                        Belum terdaftar sebagai donatur?
                        <a class="ml-1 font-bold text-[#D62828] hover:underline" href="{{ route('register.page') }}">
                            Daftar sekarang
                        </a>
                    </div>

                    <div class="mt-7 border-t border-[#12355B]/10 pt-6">
                        <p class="text-center text-[10px] font-bold uppercase tracking-[.16em] text-[#8192A3]">
                            Akses Pengelola
                        </p>
                        <a
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-[#12355B]/15 bg-[#F1EEE8] py-3.5 text-xs font-bold text-[#12355B] transition hover:border-[#12355B]/30 hover:bg-[#E7E1D7] active:scale-[0.99]"
                            href="{{ route('admin.login') }}"
                        >
                            <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            Login sebagai Admin
                            <svg aria-hidden="true" fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="15">
                                <path d="M5 12h14" />
                                <path d="m14 7 5 5-5 5" />
                            </svg>
                        </a>
                        <p class="mt-2 text-center text-[10px] leading-4 text-[#8192A3]">
                            Khusus pengelola resmi Yayasan Bakti Merah Putih.
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-10 text-center text-[11px] text-[#8192A3] lg:hidden">
                © 2026 Yayasan Bakti Merah Putih · Humanitarian Editorial
            </div>
        </section>
    </main>
</body>
</html>
