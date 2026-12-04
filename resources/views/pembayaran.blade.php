<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Bakti Merah Putih</title>
    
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 16px); }
        
        @keyframes swipeUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .animate-swipe-up {
            animation: swipeUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    <div class="min-h-screen bg-[#F4F6F9] flex items-start justify-center" style="font-family: Inter, sans-serif;">
        <div class="relative w-full max-w-[430px] min-h-screen bg-[#F4F6F9] flex flex-col shadow-[0_0_80px_-20px_rgba(0,0,0,0.2)]">
            
            <!-- Header -->
            <div class="sticky top-0 z-20 bg-white border-b border-gray-100 px-4 pt-3 pb-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button onclick="window.history.back()" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-50 text-[#1B1B1B]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left w-5 h-5"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                        </button>
                        <h1 class="text-[16px] font-extrabold text-[#1B1B1B] leading-tight" style="font-family: 'Plus Jakarta Sans', sans-serif;">Kelola Pembayaran</h1>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden animate-swipe-up">
                <div class="flex-1 flex flex-col overflow-hidden" style="opacity: 1; transform: none;">
                    <div class="flex-1 overflow-y-auto pb-24">
                        
                        <!-- Active Checkout -->
                        @if(!empty($nominal) && !empty($campaign_id))
                        <div class="mx-4 mt-5">
                            <h3 class="font-extrabold text-[14px] text-[#1B1B1B] mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Selesaikan Donasi Anda</h3>
                            <form method="POST" action="{{ route('pembayaran.process') }}" class="bg-white rounded-[20px] p-5 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] border border-[#D62828]/20">
                                @csrf
                                <input type="hidden" name="campaign_id" value="{{ $campaign_id }}">
                                <input type="hidden" name="nominal" value="{{ $nominal }}">
                                <input type="hidden" name="payment" value="{{ $payment }}">
                                <input type="hidden" name="donation_type" value="{{ $donation_type ?? 'umum' }}">
                                <input type="hidden" name="package_label" value="{{ $package_label ?? '' }}">

                                @if($errors->any())
                                    <div class="mb-3 rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700 font-semibold">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <div class="flex items-start gap-3">
                                    <div class="w-12 h-12 rounded-full bg-[#FFF1F1] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart w-6 h-6 text-[#D62828]"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#D62828] mb-1">{{ $category ?? 'Donasi' }}</p>
                                        <p class="text-[14px] font-bold text-[#12355B] leading-snug mb-3">{{ $title ?? 'Program Kebaikan' }}</p>

                                        <div class="flex items-center justify-between py-2 border-t border-dashed border-gray-200">
                                            <span class="text-xs text-gray-500 font-semibold">Total Donasi</span>
                                            <span class="text-[15px] font-extrabold text-[#1B1B1B]">Rp {{ number_format($nominal, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between py-2 border-b border-dashed border-gray-200 mb-4">
                                            <span class="text-xs text-gray-500 font-semibold">Metode</span>
                                            <span class="text-xs font-bold text-[#12355B] bg-[#F1EEE8] px-2 py-1 rounded-md">{{ str_replace('_', ' ', $payment ?? 'QRIS') }}</span>
                                        </div>

                                        <button type="submit" class="w-full bg-[#D62828] text-white py-3 rounded-xl text-sm font-bold active:scale-95 transition hover:bg-[#b91e26]">
                                            Bayar Sekarang
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @endif

                        <!-- QRIS Payment Section -->
                        <div class="mx-4 mt-5">
                            <h3 class="font-extrabold text-[14px] text-[#1B1B1B] mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Scan QRIS untuk Bayar</h3>
                            <div class="bg-white rounded-[20px] p-5 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] border border-gray-100">
                                <div class="flex flex-col items-center">
                                    <!-- QR Code Image -->
                                    <div class="relative bg-white p-4 rounded-2xl border-2 border-dashed border-gray-200 mb-4">
                                        <img src="{{ asset('images/payment/qris-default.jpeg') }}" alt="QRIS Code" class="w-64 h-64 object-contain">
                                        <div class="absolute -top-3 -right-3 w-12 h-12 bg-[#12355B] rounded-full flex items-center justify-center shadow-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6"><rect width="5" height="5" x="3" y="3" rx="1"></rect><rect width="5" height="5" x="16" y="3" rx="1"></rect><rect width="5" height="5" x="3" y="16" rx="1"></rect><path d="M21 16h-3a2 2 0 0 0-2 2v3"></path><path d="M21 21v.01"></path><path d="M12 7v3a2 2 0 0 1-2 2H7"></path><path d="M3 12h.01"></path><path d="M12 3h.01"></path><path d="M12 16v.01"></path><path d="M16 12h1"></path><path d="M21 12v.01"></path><path d="M12 21v-1"></path></svg>
                                        </div>
                                    </div>

                                    <!-- QRIS Info -->
                                    <div class="text-center mb-4">
                                        <p class="text-[13px] font-bold text-[#1B1B1B] mb-1">QRIS Payment</p>
                                        <p class="text-[11px] text-gray-500">Scan kode QR di atas dengan aplikasi<br>e-wallet atau mobile banking Anda</p>
                                    </div>

                                    <!-- Supported Apps -->
                                    <div class="flex items-center gap-4 grayscale opacity-60 mb-4">
                                        <img src="/logo/GoPay Logo - Colored - zonalogo.com.webp" class="h-5 object-contain" alt="GoPay">
                                        <img src="/logo/Dana App Icon - Colored - zonalogo.com.webp" class="h-5 object-contain" alt="Dana">
                                        <img src="/logo/Bank Central Asia (BCA) Logo - Colored - 818x256 - zonalogo.com.webp" class="h-6 object-contain" alt="BCA">
                                    </div>

                                    <!-- Download Button -->
                                    <a href="{{ asset('images/payment/qris-default.jpeg') }}" download="QRIS_BaktiMerahPutih.jpeg" class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-[#12355B] text-white rounded-xl text-[13px] font-bold active:scale-95 transition hover:bg-[#0d1f35]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg>
                                        Download QRIS
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Saldo E-Wallet -->
                        <div class="mx-4 mt-5">
                            <h3 class="font-extrabold text-[14px] text-[#1B1B1B] mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Saldo Kebaikan</h3>
                            <div class="bg-white rounded-[20px] p-5 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-rose-50 rounded-full blur-2xl -mr-10 -mt-10"></div>
                                <div class="relative z-10 flex items-center justify-between">
                                    <div>
                                        <p class="text-gray-500 text-[11px] font-bold mb-1">Saldo Tersedia</p>
                                        <p class="text-[#1B1B1B] text-[24px] font-extrabold leading-none" style="font-family: 'Plus Jakarta Sans', sans-serif;">Rp 125.000</p>
                                    </div>
                                    <button class="bg-[#D62828] text-white px-4 py-2 rounded-full text-[11px] font-bold active:scale-95 transition-transform flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-3.5 h-3.5"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg> Top Up
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Tersimpan -->
                        <div class="mx-4 mt-6">
                            <h3 class="font-extrabold text-[14px] text-[#1B1B1B] mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Metode Tersimpan</h3>
                            
                            <div class="space-y-3">
                                <!-- OVO -->
                                <div class="bg-white rounded-[16px] p-3 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] flex items-center justify-between border border-emerald-50">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0 border border-gray-100">
                                            <span class="text-purple-600 font-extrabold text-[12px] italic">OVO</span>
                                        </div>
                                        <div>
                                            <p class="text-[13px] font-bold text-[#1B1B1B]">OVO - 0812****990</p>
                                            <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-full mt-1 inline-block">Utama</span>
                                        </div>
                                    </div>
                                    <button class="text-gray-400 p-2 active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-more-vertical w-4 h-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                    </button>
                                </div>
                                
                                <!-- GoPay -->
                                <div class="bg-white rounded-[16px] p-3 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] flex items-center justify-between border border-transparent">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0 border border-gray-100">
                                            <span class="text-blue-500 font-extrabold text-[11px]">GoPay</span>
                                        </div>
                                        <div>
                                            <p class="text-[13px] font-bold text-[#1B1B1B]">GoPay - 0812****990</p>
                                        </div>
                                    </div>
                                    <button class="text-gray-400 p-2 active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-more-vertical w-4 h-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                    </button>
                                </div>
                                
                                <!-- BCA -->
                                <div class="bg-white rounded-[16px] p-3 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] flex items-center justify-between border border-transparent">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-10 rounded-xl bg-gray-50 flex items-center justify-center shrink-0 border border-gray-100">
                                            <span class="text-blue-800 font-extrabold text-[12px] italic">BCA</span>
                                        </div>
                                        <div>
                                            <p class="text-[13px] font-bold text-[#1B1B1B]">Bank BCA</p>
                                            <p class="text-[11px] text-gray-500 mt-0.5">**** **** 8821</p>
                                        </div>
                                    </div>
                                    <button class="text-gray-400 p-2 active:scale-95">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-more-vertical w-4 h-4"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <button class="w-full mt-4 flex items-center justify-center gap-2 py-3.5 rounded-[16px] border border-dashed border-gray-300 bg-gray-50 text-[13px] font-bold text-gray-500 active:bg-gray-100 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-4 h-4"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                                Tambah Metode Pembayaran
                            </button>
                        </div>
                        
                        <!-- Auto-Debet -->
                        <div class="mx-4 mt-6">
                            <h3 class="font-extrabold text-[14px] text-[#1B1B1B] mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">Donasi Rutin (Auto-Debet)</h3>
                            <div class="bg-white rounded-[16px] p-4 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.08)] flex items-start justify-between">
                                <div>
                                    <p class="text-[13px] font-bold text-[#1B1B1B] mb-1">Sedekah Subuh Harian</p>
                                    <p class="text-[11px] text-gray-500 mb-2">Rp 10.000 / hari dari saldo OVO</p>
                                    <div class="flex items-center gap-1.5 text-[10px] text-emerald-600 font-bold">
                                        <span class="relative flex h-2 w-2">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                        Aktif
                                    </div>
                                </div>
                                <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                    <input type="checkbox" checked name="toggle" id="toggle1" class="checked:bg-emerald-500 outline-none focus:outline-none right-0 duration-200 ease-in absolute block w-5 h-5 rounded-full bg-white border-4 border-emerald-500 appearance-none cursor-pointer" style="top: -2px; right: -2px; border-width: 5px;"/>
                                    <label for="toggle1" class="block overflow-hidden h-4 rounded-full bg-emerald-200 cursor-pointer"></label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
