<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Administrator — Bakti Merah Putih</title>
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
<body class="bg-[#f6f7f9] antialiased">
    <main class="grid min-h-screen bg-[#f6f7f9] lg:grid-cols-[1.05fr_.95fr]">
        <section class="relative hidden overflow-hidden bg-[#102a47] lg:block">
            <img
                alt="Program kemanusiaan Bakti Merah Putih"
                class="absolute inset-0 h-full w-full object-cover opacity-40"
                src="{{ asset('assets/program-sosial.jpeg') }}"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-[#102a47]/80 via-[#102a47]/75 to-[#102a47]"></div>
            <div class="relative flex min-h-screen flex-col justify-between p-12 text-white">
                <a class="w-fit" href="{{ url('/') }}">
                    <img
                        alt="Bakti Merah Putih"
                        class="h-auto w-[110px]"
                        src="{{ asset('assets/logo-bmp-white.png') }}"
                    />
                </a>
                <div class="max-w-xl">
                    <span class="rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[.2em] text-[#f4aaaa]">
                        Pusat Kendali Yayasan
                    </span>
                    <h1 class="mt-6 font-display text-5xl font-extrabold leading-tight tracking-[-.04em]">
                        Kelola amanah dengan data yang transparan.
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-7 text-white/70">
                        Pantau program, verifikasi donasi, terbitkan laporan penyaluran, dan
                        kelola data donatur dari satu ruang kerja aman.
                    </p>
                </div>
                <p class="text-xs text-white/[0.45]">
                    © 2026 Yayasan Bakti Merah Putih · Portal Operasional Resmi
                </p>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md">
                <div class="mb-10 flex items-center justify-between">
                    <a
                        class="text-xs font-bold text-[#62758a] transition hover:text-[#d62828]"
                        href="{{ auth()->check() ? route('dashboard') : url('/') }}"
                    >
                        ← Kembali ke portal
                    </a>
                    <img
                        alt="Bakti Merah Putih"
                        class="h-auto w-[92px] lg:hidden"
                        src="{{ asset('assets/logo-bmp.png') }}"
                    />
                </div>
                <span class="text-[11px] font-extrabold uppercase tracking-[.2em] text-[#d62828]">
                    Portal Administrator
                </span>
                <h2 class="mt-3 font-display text-4xl font-extrabold tracking-[-.04em] text-[#12355b]">
                    Selamat datang, Admin
                </h2>
                <p class="mt-3 text-sm leading-6 text-[#62758a]">
                    Masuk menggunakan akun pengelola resmi organisasi. Autentikasi dan sesi
                    admin dikelola secara aman oleh platform.
                </p>

                <div class="mt-8 rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-[0_18px_60px_rgba(18,53,91,.10)]">
                    <div class="flex items-start gap-4 rounded-2xl bg-[#f1eee8] p-4">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#12355b] text-lg text-white">
                            ✓
                        </span>
                        <div>
                            <p class="text-sm font-extrabold text-[#12355b]">
                                Akses admin terverifikasi
                            </p>
                            <p class="mt-1 text-xs leading-5 text-[#62758a]">
                                Hanya pengelola resmi Bakti Merah Putih yang memiliki hak akses ke pusat kendali operasional.
                            </p>
                        </div>
                    </div>

                    @if(auth()->check() && auth()->user()->is_admin)
                        <a
                            class="mt-5 flex w-full items-center justify-center gap-2 rounded-2xl bg-[#d62828] px-5 py-4 text-sm font-bold text-white shadow-md transition hover:bg-[#b91e26]"
                            href="{{ route('admin') }}"
                        >
                            Masuk ke Control Center <span aria-hidden="true">→</span>
                        </a>
                        <a
                            class="mt-3 flex w-full items-center justify-center rounded-2xl border border-[#12355b]/15 px-5 py-3.5 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                            href="{{ route('dashboard') }}"
                        >
                            Lihat Portal Donatur
                        </a>
                    @else
                        <form action="{{ route('login') }}" class="mt-5 space-y-4" method="POST">
                            @csrf
                            <div>
                                <label class="mb-1 block text-xs font-bold text-[#12355b]" for="admin-email">
                                    Email Administrator
                                </label>
                                <input
                                    class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-3 text-xs text-[#12355b] outline-none focus:border-[#d62828] focus:bg-white"
                                    id="admin-email"
                                    name="email"
                                    placeholder="admin@baktimerahputih.org"
                                    required
                                    type="email"
                                    value="{{ old('email') }}"
                                />
                                @error('email')
                                    <p class="mt-1 text-xs font-medium text-[#d62828]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-bold text-[#12355b]" for="admin-password">
                                    Kata Sandi
                                </label>
                                <input
                                    class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-3 text-xs text-[#12355b] outline-none focus:border-[#d62828] focus:bg-white"
                                    id="admin-password"
                                    name="password"
                                    placeholder="••••••••"
                                    required
                                    type="password"
                                />
                            </div>
                            <button
                                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#d62828] px-5 py-4 text-sm font-bold text-white shadow-md transition hover:bg-[#b91e26]"
                                type="submit"
                            >
                                Masuk ke Control Center <span aria-hidden="true">→</span>
                            </button>
                        </form>
                    @endif
                </div>
                <p class="mt-6 text-center text-[11px] leading-5 text-[#8192a3]">
                    Aktivitas admin tercatat. Jangan bagikan akses atau sesi kepada pihak lain.
                </p>
            </div>
        </section>
    </main>
</body>
</html>
