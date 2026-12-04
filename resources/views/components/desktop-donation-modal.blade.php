<div
    id="desktopDonationModal"
    aria-labelledby="donation-title"
    aria-modal="true"
    class="hidden fixed inset-0 z-[80] flex items-end justify-center bg-[#142B3D]/[0.65] p-0 backdrop-blur-sm sm:items-center sm:p-5"
    role="dialog"
>
    <!-- Form Panel -->
    <div
        id="df-form-panel"
        class="max-h-[94dvh] w-full max-w-xl overflow-y-auto rounded-t-[2rem] bg-[#FFFCF7] shadow-2xl sm:rounded-[2rem]"
        onclick="event.stopPropagation()"
    >
        <div class="sticky top-0 z-10 flex items-start justify-between gap-5 border-b border-[#173047]/[0.10] bg-[#FFFCF7]/[0.95] px-5 pb-4 pt-5 backdrop-blur sm:px-7 sm:pt-7">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#C83432]">
                    Donasi aman &amp; transparan
                </p>
                <h2 class="mt-1 font-display text-xl font-extrabold text-[#173047]" id="donation-title">
                    Pilih cara berbagi
                </h2>
            </div>
            <button
                type="button"
                aria-label="Tutup formulir donasi"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#F1EDE5] text-[#173047] transition hover:bg-[#E7DFD3]"
                onclick="closeDesktopDonationModal()"
            >
                <svg aria-hidden="true" fill="none" height="19" viewBox="0 0 24 24" width="19">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-linecap="round" stroke-width="2" />
                </svg>
            </button>
        </div>

        <div class="p-5 sm:p-7">
            <div class="grid grid-cols-2 rounded-2xl bg-[#F1EDE5] p-1">
                <button
                    type="button"
                    id="df-tab-general"
                    onclick="dfSetTab('general')"
                    class="rounded-xl bg-white px-3 py-3 text-xs font-bold leading-4 text-[#C83432] shadow-sm transition"
                >
                    Donasi Umum Bidang
                </button>
                <button
                    type="button"
                    id="df-tab-package"
                    onclick="dfSetTab('package')"
                    class="rounded-xl px-3 py-3 text-xs font-bold leading-4 text-[#647586] transition"
                >
                    Paket Donasi Spesifik
                </button>
            </div>

            <!-- General Tab -->
            <div id="df-panel-general" class="mt-6 space-y-5">
                <div>
                    <label class="mb-2 block text-xs font-bold text-[#173047]" for="donation-category">
                        Bidang penyaluran
                    </label>
                    <select
                        class="w-full rounded-2xl border border-[#173047]/[0.12] bg-white px-4 py-3.5 text-sm font-semibold text-[#173047] outline-none focus:border-[#C83432]"
                        id="donation-category"
                        onchange="dfSetCategory(this.value)"
                    >
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Sosial & Kemanusiaan" selected>Sosial &amp; Kemanusiaan</option>
                        <option value="Lingkungan">Lingkungan</option>
                        <option value="Fasilitas Ibadah">Fasilitas Ibadah</option>
                    </select>
                </div>

                <div>
                    <p class="mb-2 text-xs font-bold text-[#173047]">Nominal cepat</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <button type="button" data-amount="20000" onclick="dfSelectQuickAmount(20000)" class="df-quick-btn rounded-xl border border-[#173047]/[0.10] bg-white px-2 py-3 text-xs font-bold text-[#173047] transition">Rp 20.000</button>
                        <button type="button" data-amount="50000" onclick="dfSelectQuickAmount(50000)" class="df-quick-btn rounded-xl border border-[#C83432] bg-[#FFF0ED] px-2 py-3 text-xs font-bold text-[#C83432] transition">Rp 50.000</button>
                        <button type="button" data-amount="100000" onclick="dfSelectQuickAmount(100000)" class="df-quick-btn rounded-xl border border-[#173047]/[0.10] bg-white px-2 py-3 text-xs font-bold text-[#173047] transition">Rp 100.000</button>
                        <button type="button" data-amount="250000" onclick="dfSelectQuickAmount(250000)" class="df-quick-btn rounded-xl border border-[#173047]/[0.10] bg-white px-2 py-3 text-xs font-bold text-[#173047] transition">Rp 250.000</button>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-xs font-bold text-[#173047]" for="custom-amount">
                        Nominal fleksibel
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-[#173047]">
                            Rp
                        </span>
                        <input
                            class="w-full rounded-2xl border border-[#173047]/[0.12] bg-white py-3.5 pl-12 pr-4 text-sm font-bold text-[#173047] outline-none focus:border-[#C83432]"
                            id="custom-amount"
                            inputmode="numeric"
                            oninput="dfOnCustomInput(this)"
                            value="50000"
                        />
                    </div>
                </div>
            </div>

            <!-- Package Tab -->
            <div id="df-panel-package" class="mt-6 hidden space-y-2.5">
                <button
                    type="button"
                    data-pkg-index="0"
                    onclick="dfSelectPackage(0)"
                    class="df-pkg-btn flex w-full items-center justify-between gap-4 rounded-2xl border border-[#173047]/[0.10] bg-white p-4 text-left transition"
                >
                    <span>
                        <span class="block text-sm font-extrabold text-[#173047]">Paket Berbagi</span>
                        <span class="mt-1 block text-[11px] text-[#647586]">Kebaikan ringan, dampak bersama</span>
                    </span>
                    <span class="shrink-0 text-xs font-extrabold text-[#C83432]">Rp 20.000</span>
                </button>
                <button
                    type="button"
                    data-pkg-index="1"
                    onclick="dfSelectPackage(1)"
                    class="df-pkg-btn flex w-full items-center justify-between gap-4 rounded-2xl border border-[#C83432] bg-[#FFF0ED] p-4 text-left transition"
                >
                    <span>
                        <span class="block text-sm font-extrabold text-[#173047]">Paket Peduli</span>
                        <span class="mt-1 block text-[11px] text-[#647586]">Dukungan untuk kebutuhan prioritas</span>
                    </span>
                    <span class="shrink-0 text-xs font-extrabold text-[#C83432]">Rp 50.000</span>
                </button>
                <button
                    type="button"
                    data-pkg-index="2"
                    onclick="dfSelectPackage(2)"
                    class="df-pkg-btn flex w-full items-center justify-between gap-4 rounded-2xl border border-[#173047]/[0.10] bg-white p-4 text-left transition"
                >
                    <span>
                        <span class="block text-sm font-extrabold text-[#173047]">Paket Pengadaan Sajadah</span>
                        <span class="mt-1 block text-[11px] text-[#647586]">Pengadaan perlengkapan ibadah terkurasi</span>
                    </span>
                    <span class="shrink-0 text-xs font-extrabold text-[#C83432]">Rp 100.000</span>
                </button>
            </div>

            <div class="my-6 h-px bg-[#173047]/[0.10]"></div>

            <div>
                <div class="mb-3 flex items-center justify-between gap-3">
                    <p class="text-xs font-bold text-[#173047]">Metode pembayaran</p>
                    <span class="rounded-full bg-[#EAF5EE] px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-[#246B45]">
                        Verifikasi Otomatis Instan
                    </span>
                </div>
                <div class="space-y-2">
                    <button
                        type="button"
                        data-method="QRIS"
                        data-label="QRIS"
                        onclick="dfSelectPayment('QRIS')"
                        class="df-method-btn flex w-full items-center gap-3 rounded-2xl border border-[#173047] bg-[#173047] p-3.5 text-left text-white transition"
                    >
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/[0.12]">
                            <svg aria-hidden="true" fill="none" height="18" viewBox="0 0 24 24" width="18">
                                <rect height="14" rx="2" stroke="currentColor" stroke-width="1.8" width="18" x="3" y="5" />
                                <path d="M3 10h18" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-xs font-bold">QRIS</span>
                            <span class="df-method-note mt-0.5 block text-[10px] text-white/[0.65]">Semua aplikasi pembayaran</span>
                        </span>
                    </button>
                    <button
                        type="button"
                        data-method="VA_BCA"
                        data-label="Virtual Account Bank"
                        onclick="dfSelectPayment('VA_BCA')"
                        class="df-method-btn flex w-full items-center gap-3 rounded-2xl border border-[#173047]/[0.10] bg-white p-3.5 text-left text-[#173047] transition"
                    >
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#F1EDE5]">
                            <svg aria-hidden="true" fill="none" height="18" viewBox="0 0 24 24" width="18">
                                <rect height="14" rx="2" stroke="currentColor" stroke-width="1.8" width="18" x="3" y="5" />
                                <path d="M3 10h18" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-xs font-bold">Virtual Account Bank</span>
                            <span class="df-method-note mt-0.5 block text-[10px] text-[#647586]">BCA, BSI, BRI, Mandiri</span>
                        </span>
                    </button>
                    <button
                        type="button"
                        data-method="GOPAY"
                        data-label="E-Wallet"
                        onclick="dfSelectPayment('GOPAY')"
                        class="df-method-btn flex w-full items-center gap-3 rounded-2xl border border-[#173047]/[0.10] bg-white p-3.5 text-left text-[#173047] transition"
                    >
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#F1EDE5]">
                            <svg aria-hidden="true" fill="none" height="18" viewBox="0 0 24 24" width="18">
                                <rect height="14" rx="2" stroke="currentColor" stroke-width="1.8" width="18" x="3" y="5" />
                                <path d="M3 10h18" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-xs font-bold">E-Wallet</span>
                            <span class="df-method-note mt-0.5 block text-[10px] text-[#647586]">GoPay, OVO, ShopeePay</span>
                        </span>
                    </button>
                </div>
            </div>

            <button
                type="button"
                id="df-submit-btn"
                onclick="dfSubmitDonation()"
                class="mt-6 w-full rounded-2xl bg-[#C83432] px-5 py-4 text-sm font-extrabold text-white shadow-lg shadow-[#C83432]/20 transition hover:-translate-y-0.5 hover:bg-[#A92326] disabled:cursor-not-allowed disabled:opacity-50"
            >
                Lanjutkan Pembayaran · Rp 50.000
            </button>
            <p class="mt-3 text-center text-[10px] leading-4 text-[#7B8793]">
                Rincian tujuan, nominal, dan metode pembayaran ditampilkan kembali sebelum transaksi diproses.
            </p>
        </div>
    </div>

    <!-- Guest Ready Panel -->
    <div
        id="df-ready-panel"
        class="hidden w-full max-w-md rounded-t-[2rem] bg-[#FFFCF7] p-7 text-center shadow-2xl sm:rounded-[2rem]"
        onclick="event.stopPropagation()"
    >
        <div class="mx-auto mb-5 grid h-16 w-16 place-items-center rounded-full bg-[#EAF5EE] text-[#246B45]">
            <svg aria-hidden="true" fill="none" height="32" viewBox="0 0 24 24" width="32">
                <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
            </svg>
        </div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-[#C83432]">
            Pilihan donasi siap
        </p>
        <h2 class="font-display text-2xl font-extrabold text-[#173047]" id="donation-ready-title">
            Rp 50.000
        </h2>
        <p class="mx-auto mt-3 max-w-xs text-sm leading-6 text-[#647586]" id="df-ready-note">
            Metode QRIS telah dipilih. Instruksi pembayaran aman akan ditampilkan pada tahap pembayaran.
        </p>
        <div class="mt-5 rounded-2xl bg-[#EAF5EE] px-4 py-3 text-xs font-bold text-[#246B45]">
            Verifikasi Otomatis Instan
        </div>
        <div class="mt-6 space-y-2.5">
            <a
                id="df-login-continue-link"
                href="{{ route('login') }}"
                class="block w-full rounded-2xl bg-[#C83432] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#A92326]"
            >
                Masuk &amp; Lanjutkan Pembayaran
            </a>
            <button
                type="button"
                class="w-full rounded-2xl border border-[#173047]/[0.12] bg-white px-5 py-3 text-xs font-bold text-[#173047] transition hover:bg-[#F1EDE5]"
                onclick="closeDesktopDonationModal()"
            >
                Selesai
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const campaignCatalog = @json($donationCampaignMap);
    const isAuthenticated = @json(auth()->check());
    const packages = [
        { amount: 20000, label: 'Paket Berbagi' },
        { amount: 50000, label: 'Paket Peduli' },
        { amount: 100000, label: 'Paket Pengadaan Sajadah' },
    ];
    const methodLabels = {
        QRIS: 'QRIS',
        VA_BCA: 'Virtual Account Bank',
        GOPAY: 'E-Wallet',
    };

    const state = window.__bmpDonationFlowState = window.__bmpDonationFlowState || {
        tab: 'general',
        category: 'Sosial & Kemanusiaan',
        programTitle: '',
        campaignId: null,
        amount: 50000,
        customAmount: '50000',
        selectedPackage: 1,
        paymentMethod: 'QRIS',
    };

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            currency: 'IDR',
            maximumFractionDigits: 0,
            style: 'currency',
        }).format(value || 0).replace('Rp', 'Rp ');
    }

    function currentTotal() {
        return state.tab === 'package'
            ? packages[state.selectedPackage].amount
            : state.amount;
    }

    function resolveCampaignId() {
        if (state.campaignId) {
            return state.campaignId;
        }
        const targetCat = (state.category || '').toLowerCase();
        const found = campaignCatalog.find((item) => {
            const c = (item.category || '').toLowerCase();
            return c === targetCat || c.includes(targetCat) || targetCat.includes(c);
        });
        if (found) {
            return found.id;
        }
        return campaignCatalog.length > 0 ? campaignCatalog[0].id : '';
    }

    function render() {
        const tabGeneral = document.getElementById('df-tab-general');
        const tabPackage = document.getElementById('df-tab-package');
        const panelGeneral = document.getElementById('df-panel-general');
        const panelPackage = document.getElementById('df-panel-package');
        if (!tabGeneral || !tabPackage || !panelGeneral || !panelPackage) {
            return;
        }

        if (state.tab === 'general') {
            tabGeneral.className = 'rounded-xl bg-white px-3 py-3 text-xs font-bold leading-4 text-[#C83432] shadow-sm transition';
            tabPackage.className = 'rounded-xl px-3 py-3 text-xs font-bold leading-4 text-[#647586] transition';
            panelGeneral.classList.remove('hidden');
            panelPackage.classList.add('hidden');
        } else {
            tabPackage.className = 'rounded-xl bg-white px-3 py-3 text-xs font-bold leading-4 text-[#C83432] shadow-sm transition';
            tabGeneral.className = 'rounded-xl px-3 py-3 text-xs font-bold leading-4 text-[#647586] transition';
            panelPackage.classList.remove('hidden');
            panelGeneral.classList.add('hidden');
        }

        const catSelect = document.getElementById('donation-category');
        if (catSelect) {
            const matchedOption = Array.from(catSelect.options).find((opt) =>
                opt.value.toLowerCase() === (state.category || '').toLowerCase()
            );
            if (matchedOption) {
                catSelect.value = matchedOption.value;
            }
        }

        document.querySelectorAll('.df-quick-btn').forEach((btn) => {
            const val = Number(btn.getAttribute('data-amount'));
            if (state.amount === val) {
                btn.className = 'df-quick-btn rounded-xl border border-[#C83432] bg-[#FFF0ED] px-2 py-3 text-xs font-bold text-[#C83432] transition';
            } else {
                btn.className = 'df-quick-btn rounded-xl border border-[#173047]/[0.10] bg-white px-2 py-3 text-xs font-bold text-[#173047] transition';
            }
        });

        const customInput = document.getElementById('custom-amount');
        if (customInput && customInput.value !== state.customAmount) {
            customInput.value = state.customAmount;
        }

        document.querySelectorAll('.df-pkg-btn').forEach((btn) => {
            const idx = Number(btn.getAttribute('data-pkg-index'));
            if (state.selectedPackage === idx) {
                btn.className = 'df-pkg-btn flex w-full items-center justify-between gap-4 rounded-2xl border border-[#C83432] bg-[#FFF0ED] p-4 text-left transition';
            } else {
                btn.className = 'df-pkg-btn flex w-full items-center justify-between gap-4 rounded-2xl border border-[#173047]/[0.10] bg-white p-4 text-left transition';
            }
        });

        document.querySelectorAll('.df-method-btn').forEach((btn) => {
            const id = btn.getAttribute('data-method');
            const note = btn.querySelector('.df-method-note');
            const iconBox = btn.querySelector('span');
            if (state.paymentMethod === id) {
                btn.className = 'df-method-btn flex w-full items-center gap-3 rounded-2xl border border-[#173047] bg-[#173047] p-3.5 text-left text-white transition';
                if (iconBox) iconBox.className = 'grid h-9 w-9 place-items-center rounded-xl bg-white/[0.12]';
                if (note) note.className = 'df-method-note mt-0.5 block text-[10px] text-white/[0.65]';
            } else {
                btn.className = 'df-method-btn flex w-full items-center gap-3 rounded-2xl border border-[#173047]/[0.10] bg-white p-3.5 text-left text-[#173047] transition';
                if (iconBox) iconBox.className = 'grid h-9 w-9 place-items-center rounded-xl bg-[#F1EDE5]';
                if (note) note.className = 'df-method-note mt-0.5 block text-[10px] text-[#647586]';
            }
        });

        const total = currentTotal();
        const submitBtn = document.getElementById('df-submit-btn');
        if (submitBtn) {
            submitBtn.textContent = 'Lanjutkan Pembayaran · ' + formatRupiah(total);
            submitBtn.disabled = total < 1000;
        }
    }

    window.dfSetTab = function (tab) {
        state.tab = tab;
        render();
    };

    window.dfSetCategory = function (cat) {
        state.category = cat;
        state.campaignId = null;
        render();
    };

    window.dfSelectQuickAmount = function (val) {
        state.amount = val;
        state.customAmount = String(val);
        render();
    };

    window.dfOnCustomInput = function (el) {
        const cleaned = el.value.replace(/\D/g, '');
        el.value = cleaned;
        state.customAmount = cleaned;
        state.amount = Number(cleaned || 0);
        render();
    };

    window.dfSelectPackage = function (idx) {
        state.selectedPackage = idx;
        render();
    };

    window.dfSelectPayment = function (method) {
        state.paymentMethod = method;
        render();
    };

    window.dfSubmitDonation = function () {
        const total = currentTotal();
        if (total < 1000) return;

        const cid = resolveCampaignId();
        const isPackage = state.tab === 'package';
        const pkgLabel = isPackage ? packages[state.selectedPackage].label : '';
        const title = isPackage
            ? (state.programTitle || pkgLabel)
            : (state.programTitle || 'Donasi ' + state.category);

        const params = new URLSearchParams({
            nominal: String(total),
            payment: state.paymentMethod,
            category: state.category,
            title: title,
            campaign_id: String(cid || ''),
            donation_type: isPackage ? 'paket' : 'umum',
            package_label: pkgLabel,
        });
        const checkoutUrl = '/pembayaran?' + params.toString();

        if (isAuthenticated && cid) {
            window.location.href = checkoutUrl;
            return;
        }

        const loginLink = document.getElementById('df-login-continue-link');
        if (loginLink) {
            loginLink.setAttribute('href', cid ? checkoutUrl : '{{ route('login') }}');
        }

        const formPanel = document.getElementById('df-form-panel');
        const readyPanel = document.getElementById('df-ready-panel');
        const readyTitle = document.getElementById('donation-ready-title');
        const readyNote = document.getElementById('df-ready-note');
        if (readyTitle) readyTitle.textContent = formatRupiah(total);
        if (readyNote) {
            const label = methodLabels[state.paymentMethod] || state.paymentMethod;
            readyNote.textContent = 'Metode ' + label + ' telah dipilih. Instruksi pembayaran aman akan ditampilkan pada tahap pembayaran.';
        }
        if (formPanel && readyPanel) {
            formPanel.classList.add('hidden');
            readyPanel.classList.remove('hidden');
        }
    };

    window.openDesktopDonationModal = function (category = 'Sosial & Kemanusiaan', title = '', campaignId = null) {
        const modal = document.getElementById('desktopDonationModal');
        if (!modal) return;

        state.category = category || 'Sosial & Kemanusiaan';
        state.programTitle = title || '';
        state.campaignId = campaignId || null;

        const titleEl = document.getElementById('donation-title');
        if (titleEl) {
            titleEl.textContent = title || 'Pilih cara berbagi';
        }

        const formPanel = document.getElementById('df-form-panel');
        const readyPanel = document.getElementById('df-ready-panel');
        if (formPanel) formPanel.classList.remove('hidden');
        if (readyPanel) readyPanel.classList.add('hidden');

        render();
        modal.classList.remove('hidden');
    };

    window.openDonationFlowModal = window.openDesktopDonationModal;

    window.closeDesktopDonationModal = function () {
        const modal = document.getElementById('desktopDonationModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    };

    const modalEl = document.getElementById('desktopDonationModal');
    if (modalEl && !modalEl.dataset.bound) {
        modalEl.dataset.bound = '1';
        modalEl.addEventListener('click', function (e) {
            if (e.target === modalEl) {
                closeDesktopDonationModal();
            }
        });
    }

    if (!window.__bmpDonationEscBound) {
        window.__bmpDonationEscBound = true;
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDesktopDonationModal();
            }
        });
    }

    render();
})();
</script>
