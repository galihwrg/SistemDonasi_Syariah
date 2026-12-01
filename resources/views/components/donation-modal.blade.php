@props(['artwork', 'imgUrl' => null])

@php
    $imageUrl = $imgUrl ?? (filter_var($artwork->image_path, FILTER_VALIDATE_URL) 
        ? $artwork->image_path 
        : asset('storage/' . $artwork->image_path));
@endphp

<!-- Bottom Sheet (Mobile) / Centered Modal (Desktop) -->
<div id="donation-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs transition-opacity duration-300 hidden opacity-0 flex flex-col justify-end md:justify-center md:items-center md:p-4" onclick="handleModalBackdropClick(event)">
    <div id="donation-bottom-sheet" class="w-full max-w-[402px] md:max-w-[480px] mx-auto bg-[#f9f9f6] rounded-t-[28px] md:rounded-[28px] border-t md:border border-[#dadad7]/60 shadow-2xl flex flex-col max-h-[92vh] md:max-h-[88vh] overflow-hidden transform translate-y-full transition-transform duration-300" onclick="event.stopPropagation()">
        
        <!-- Drag Handle -->
        <div class="w-full flex justify-center pt-3 pb-1">
            <div class="w-10 h-1.5 rounded-full bg-[#dadad7]"></div>
        </div>

        <!-- Header Modal -->
        <div class="px-5 pt-2 pb-3.5 flex items-center justify-between border-b border-[#dadad7]/40">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-[#0f382c]/10 flex items-center justify-center text-[#0f382c]">
                    <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                </div>
                <div>
                    <h2 class="font-serif font-bold text-lg text-[#0f382c] tracking-tight leading-tight">Infaq &amp; Donasi Dakwah</h2>
                    <p class="text-[10px] text-[#5c6460]">Sedekah jariyah apresiasi karya visual umat</p>
                </div>
            </div>
            <button type="button" onclick="closeDonationModal()" class="w-8 h-8 rounded-full bg-[#dadad7]/50 hover:bg-[#dadad7] text-[#1b221f] flex items-center justify-center transition-colors" aria-label="Tutup Pop-up">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <!-- Modal Body (Scrollable) -->
        <div class="px-5 py-4 overflow-y-auto space-y-4">

            <!-- Target Karya Info Card -->
            <div class="bg-white rounded-xl p-3 border border-[#dadad7]/80 flex items-center gap-3 shadow-xs">
                <div class="w-12 h-12 rounded-lg bg-[#0f382c]/10 overflow-hidden flex-shrink-0 relative">
                    <img alt="{{ $artwork->title }}" class="w-full h-full object-cover" src="{{ $imageUrl }}">
                </div>
                <div class="flex-1 min-w-0">
                    <span class="text-[9px] uppercase tracking-wider font-semibold text-[#8c733e] block">Wakaf Visual &amp; Sedekah Jariyah</span>
                    <p class="text-xs font-serif font-bold text-[#1b221f] truncate leading-snug">{{ $artwork->title }}</p>
                    <p class="text-[10px] text-[#5c6460] truncate">Karya: {{ $artwork->user->name ?? 'Kuantum Media Relawan' }}</p>
                </div>
            </div>

            <!-- Form Donasi -->
            <form id="donation-form" method="POST" action="{{ route('donations.store') }}" class="flex flex-col gap-3.5" onsubmit="handleDonationSubmit(event)">
                @csrf
                <input type="hidden" name="artwork_id" value="{{ $artwork->id }}">

                <!-- Pilih Nominal Donasi (6 Grid Presets: 10k, 25k, 50k, 100k, 250k, 500k) -->
                <div>
                    <label class="block text-xs font-semibold text-[#1b221f] mb-2 flex items-center justify-between">
                        <span>Pilih Nominal Infaq</span>
                        <span class="text-[10px] font-normal text-[#8c733e]">Ikhlas &amp; Berkah</span>
                    </label>
                    <div class="grid grid-cols-3 gap-2" id="amount-preset-container">
                        <button type="button" onclick="selectAmount(10000, this)" class="donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center">
                            Rp 10.000
                        </button>
                        <button type="button" onclick="selectAmount(25000, this)" class="donation-btn py-2.5 px-2 rounded-xl border-2 border-[#0f382c] bg-[#0f382c]/10 text-xs font-bold text-[#0f382c] transition-all text-center shadow-xs">
                            Rp 25.000
                        </button>
                        <button type="button" onclick="selectAmount(50000, this)" class="donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center">
                            Rp 50.000
                        </button>
                        <button type="button" onclick="selectAmount(100000, this)" class="donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center">
                            Rp 100.000
                        </button>
                        <button type="button" onclick="selectAmount(250000, this)" class="donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center">
                            Rp 250.000
                        </button>
                        <button type="button" onclick="selectAmount(500000, this)" class="donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center">
                            Rp 500.000
                        </button>
                    </div>
                </div>

                <!-- Input Nominal Lainnya -->
                <div>
                    <label class="block text-xs font-medium text-[#1b221f] mb-1.5">Atau Masukkan Nominal Lain (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#5c6460]">Rp</span>
                        <input type="number" id="custom-amount" min="5000" name="amount" placeholder="Minimal 5.000" value="25000" oninput="onCustomAmountChange(this)" class="w-full h-11 pl-10 pr-3.5 text-xs font-semibold rounded-xl border border-[#dadad7] bg-white focus:outline-none focus:ring-1 focus:ring-[#0f382c] focus:border-[#0f382c]" required>
                    </div>
                </div>

                <!-- Data Donatur -->
                <div class="space-y-2.5 pt-1">
                    <div>
                        <label class="block text-xs font-medium text-[#1b221f] mb-1.5">Nama Donatur</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-[#5c6460]">person</span>
                            <input type="text" name="donor_name" value="{{ auth()->user()->name ?? 'Hamba Allah' }}" placeholder="Nama Lengkap Anda" class="w-full h-11 pl-9 pr-3.5 text-xs rounded-xl border border-[#dadad7] bg-white focus:outline-none focus:ring-1 focus:ring-[#0f382c] focus:border-[#0f382c]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#1b221f] mb-1.5">Email atau WhatsApp (Opsional Bukti Doa)</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-[#5c6460]">mail</span>
                            <input type="text" name="donor_contact" value="{{ auth()->user()->email ?? '' }}" placeholder="email@domain.com atau 0812..." class="w-full h-11 pl-9 pr-3.5 text-xs rounded-xl border border-[#dadad7] bg-white focus:outline-none focus:ring-1 focus:ring-[#0f382c] focus:border-[#0f382c]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#1b221f] mb-1.5">Doa / Pesan untuk Kreator &amp; Dakwah</label>
                        <textarea name="prayer_message" rows="2" placeholder="Tuliskan doa kebaikan atau kalimat penyemangat..." class="w-full p-2.5 text-xs rounded-xl border border-[#dadad7] bg-white focus:outline-none focus:ring-1 focus:ring-[#0f382c] focus:border-[#0f382c] resize-none">Semoga menjadi amal jariyah dan dakwah visual Kuantum Pelopor berkah selalu.</textarea>
                    </div>
                </div>

                <!-- Metode Pembayaran Syariah -->
                <div>
                    <label class="block text-xs font-semibold text-[#1b221f] mb-2 flex items-center justify-between">
                        <span>Metode Pembayaran</span>
                        <span class="text-[10px] text-[#0f382c] font-medium flex items-center gap-0.5">
                            <span class="material-symbols-outlined text-[13px]">verified_user</span> Otomatis &amp; Terverifikasi
                        </span>
                    </label>
                    <div class="space-y-1.5">
                        <!-- QRIS -->
                        <label class="payment-option flex items-center justify-between p-2.5 rounded-xl border-2 border-[#0f382c] bg-white cursor-pointer shadow-xs">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-[#0f382c]">
                                    <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-xs font-bold text-[#1b221f]">QRIS (Semua Pembayaran)</p>
                                        <span class="text-[9px] bg-[#0f382c] text-white px-1.5 py-0.2 rounded font-medium">Instan</span>
                                    </div>
                                    <p class="text-[10px] text-[#5c6460]">GoPay, OVO, Dana, ShopeePay, BCA, Mandiri</p>
                                </div>
                            </div>
                            <input type="radio" name="payment_method" value="qris" checked class="text-[#0f382c] focus:ring-[#0f382c] w-4 h-4 accent-[#0f382c]" onchange="updatePaymentStyle()">
                        </label>

                        <!-- Virtual Account BSI -->
                        <label class="payment-option flex items-center justify-between p-2.5 rounded-xl border border-[#dadad7] bg-white cursor-pointer hover:border-[#0f382c]/60">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-800">
                                    <span class="material-symbols-outlined text-[18px]">account_balance</span>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-[#1b221f]">Bank Syariah Indonesia (BSI)</p>
                                    <p class="text-[10px] text-[#5c6460]">Virtual Account Bebas Biaya Admin</p>
                                </div>
                            </div>
                            <input type="radio" name="payment_method" value="bsi_va" class="text-[#0f382c] focus:ring-[#0f382c] w-4 h-4 accent-[#0f382c]" onchange="updatePaymentStyle()">
                        </label>

                        <!-- Transfer Bank BCA/Mandiri -->
                        <label class="payment-option flex items-center justify-between p-2.5 rounded-xl border border-[#dadad7] bg-white cursor-pointer hover:border-[#0f382c]/60">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-stone-100 border border-stone-200 flex items-center justify-center text-[#5c6460]">
                                    <span class="material-symbols-outlined text-[18px]">credit_card</span>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-[#1b221f]">Transfer Antar Bank / VA Lainnya</p>
                                    <p class="text-[10px] text-[#5c6460]">BCA, BRI, Mandiri, BNI</p>
                                </div>
                            </div>
                            <input type="radio" name="payment_method" value="bank_transfer" class="text-[#0f382c] focus:ring-[#0f382c] w-4 h-4 accent-[#0f382c]" onchange="updatePaymentStyle()">
                        </label>
                    </div>
                </div>

                <!-- Footer Action Bottom Modal -->
                <div class="pt-2 flex flex-col gap-2">
                    <div class="flex items-center justify-between px-1 text-xs">
                        <span class="text-[#5c6460]">Total Donasi Dakwah</span>
                        <span id="display-total-amount" class="font-bold text-[#0f382c] text-sm font-serif">Rp 25.000</span>
                    </div>
                    <button type="submit" id="btn-submit-donation" class="w-full h-11 bg-[#0f382c] hover:bg-[#0a271f] text-white rounded-xl text-xs font-semibold flex items-center justify-center gap-2 shadow-md transition-colors active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                        <span>Lanjutkan Pembayaran Infaq</span>
                    </button>
                    <p class="text-[9px] text-center text-[#5c6460] pt-0.5">
                        Koneksi terenkripsi &amp; 100% donasi disalurkan untuk dakwah visual
                    </p>
                </div>
            </form>

            <!-- Mode Simulasi Pembayaran Sandbox (Ketika Midtrans Server Key belum diatur di .env) -->
            <div id="donation-simulation-view" class="hidden space-y-3.5">
                <!-- Info Banner Sandbox -->
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-900 text-xs flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[18px] text-amber-700 shrink-0 mt-0.5">info</span>
                    <div class="space-y-0.5">
                        <p class="font-bold text-[11px] text-amber-900">Mode Simulasi Pembayaran Infaq</p>
                        <p class="text-[10px] text-amber-800 leading-relaxed">
                            Kredensial Server Key Midtrans belum diisi di <code class="px-1 py-0.5 bg-amber-100 rounded text-[9px] font-mono">.env</code>. Sistem menggunakan modul pembayaran simulasi lokal agar Anda tetap dapat menguji alur infaq secara lengkap tanpa error.
                        </p>
                    </div>
                </div>

                <!-- Detail Tagihan Infaq -->
                <div class="p-3 bg-white rounded-xl border border-[#dadad7] space-y-2">
                    <div class="flex items-center justify-between text-xs pb-1.5 border-b border-[#dadad7]/60">
                        <span class="text-[#5c6460]">ID Transaksi:</span>
                        <span id="sim-order-id" class="font-mono font-bold text-[#0f382c]"></span>
                    </div>
                    <div class="flex items-center justify-between text-xs pb-1.5 border-b border-[#dadad7]/60">
                        <span class="text-[#5c6460]">Metode Dipilih:</span>
                        <span id="sim-method-name" class="font-semibold text-[#1b221f]">QRIS Syariah</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[#5c6460]">Total Nominal Infaq:</span>
                        <span id="sim-total-amount" class="font-bold text-[#0f382c] text-sm font-serif"></span>
                    </div>
                </div>

                <!-- Konten Instruksi QRIS Mock -->
                <div id="sim-qris-container" class="bg-white p-3.5 rounded-xl border border-[#dadad7] flex flex-col items-center text-center gap-2">
                    <div class="flex items-center gap-1.5 text-xs font-bold text-[#0f382c]">
                        <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                        <span>QRIS Syariah Nasional</span>
                    </div>
                    <div class="w-36 h-36 bg-[#f9f9f6] border border-dashed border-[#0f382c]/40 rounded-xl p-2 flex flex-col items-center justify-center relative shadow-xs">
                        <!-- Dummy QR SVG Pattern -->
                        <svg class="w-full h-full text-[#0f382c]" viewBox="0 0 100 100" fill="currentColor">
                            <rect x="5" y="5" width="28" height="28" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                            <rect x="12" y="12" width="14" height="14" rx="1"/>
                            <rect x="67" y="5" width="28" height="28" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                            <rect x="74" y="12" width="14" height="14" rx="1"/>
                            <rect x="5" y="67" width="28" height="28" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                            <rect x="12" y="74" width="14" height="14" rx="1"/>
                            <!-- Random dot matrix items -->
                            <rect x="40" y="10" width="8" height="8"/>
                            <rect x="52" y="10" width="6" height="6"/>
                            <rect x="40" y="24" width="6" height="8"/>
                            <rect x="52" y="22" width="8" height="6"/>
                            <rect x="10" y="42" width="8" height="8"/>
                            <rect x="24" y="40" width="8" height="6"/>
                            <rect x="40" y="40" width="20" height="20" rx="3" fill="#0f382c"/>
                            <rect x="68" y="42" width="6" height="8"/>
                            <rect x="80" y="40" width="8" height="6"/>
                            <rect x="42" y="68" width="8" height="8"/>
                            <rect x="56" y="72" width="6" height="8"/>
                            <rect x="72" y="68" width="8" height="6"/>
                            <rect x="84" y="72" width="8" height="8"/>
                        </svg>
                        <span class="absolute text-[8px] font-bold bg-[#0f382c] text-white px-1.5 py-0.5 rounded tracking-wider shadow">QRIS MOCK</span>
                    </div>
                    <p class="text-[10px] text-[#5c6460] leading-snug">
                        Scan dengan mobile banking (BSI, BCA, Mandiri) atau dompet digital (GoPay, Dana, ShopeePay)
                    </p>
                </div>

                <!-- Konten Instruksi Virtual Account / Transfer Mock -->
                <div id="sim-va-container" class="hidden bg-white p-3.5 rounded-xl border border-[#dadad7] space-y-2">
                    <p class="text-xs font-semibold text-[#1b221f]">Nomor Virtual Account / Rekening:</p>
                    <div class="flex items-center justify-between p-2.5 bg-[#f9f9f6] rounded-lg border border-[#dadad7]">
                        <span class="font-mono font-bold text-sm text-[#0f382c]">9870 0108 2026 1130</span>
                        <span class="text-[10px] text-[#8c733e] font-semibold">BSI Syariah</span>
                    </div>
                    <p class="text-[10px] text-[#5c6460]">Atas Nama: <strong class="text-[#1b221f]">Kuantum Pelopor Wakaf Visual</strong></p>
                </div>

                <!-- Tombol Aksi Simulasi -->
                <div class="pt-2 flex flex-col gap-2">
                    <button type="button" id="btn-simulate-complete" onclick="executeSimulateSettlement()" class="w-full h-11 bg-[#0f382c] hover:bg-[#0a271f] text-white rounded-xl text-xs font-semibold flex items-center justify-center gap-2 shadow-md transition-colors active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        <span>Simulasikan Pembayaran Berhasil (Lunas)</span>
                    </button>
                    <button type="button" onclick="closeDonationModal()" class="w-full py-2 text-center text-xs text-[#5c6460] hover:text-[#1b221f] transition-colors">
                        Tutup &amp; Simpan Status Menunggu (Pending)
                    </button>
                </div>
            </div>

            <!-- Alert Sukses Pasca Submit -->
            <div id="donation-success-alert" class="hidden p-4 rounded-xl bg-[#c1ecda]/40 border border-[#a6d0be] text-[#002117] flex flex-col gap-2">
                <div class="flex items-center gap-2 text-xs font-bold">
                    <span class="material-symbols-outlined text-[#0f382c] text-lg">check_circle</span>
                    <span>Jazakumullah Khairan!</span>
                </div>
                <p id="donation-success-message" class="text-[11px] text-[#0f382c] leading-relaxed">
                    Data niat infaq Anda telah tercatat dengan amanah. Modul pembayaran otomatis terhubung pada Sprint 4.
                </p>
                <div class="pt-2 flex justify-end gap-2">
                    <a href="{{ route('admin.transactions.index') }}" class="px-3 py-1.5 rounded-lg border border-[#0f382c] text-[#0f382c] text-xs font-semibold hover:bg-[#0f382c]/10 transition-colors">
                        Lihat Data Transaksi
                    </a>
                    <button type="button" onclick="closeDonationModal()" class="px-3 py-1.5 rounded-lg bg-[#0f382c] text-white text-xs font-semibold">
                        Selesai
                    </button>
                </div>
            </div>

        </div>

        <!-- iOS Home Indicator -->
        <div class="w-full flex justify-center pt-1.5 pb-2">
            <div class="w-32 h-1 rounded-full bg-[#dadad7]"></div>
        </div>

    </div>
</div>

<script>
    let currentDonationAmount = 25000;
    let activeDonationOrderId = null;
    let activeDonationData = null;

    function openDonationModal() {
        const modal = document.getElementById('donation-modal');
        const sheet = document.getElementById('donation-bottom-sheet');
        if (!modal || !sheet) return;

        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            sheet.classList.remove('translate-y-full');
        }, 10);
    }

    function closeDonationModal() {
        const modal = document.getElementById('donation-modal');
        const sheet = document.getElementById('donation-bottom-sheet');
        if (!modal || !sheet) return;

        modal.classList.add('opacity-0');
        sheet.classList.add('translate-y-full');
        setTimeout(() => {
            modal.classList.add('hidden');
            // reset all states
            const alertBox = document.getElementById('donation-success-alert');
            const simView = document.getElementById('donation-simulation-view');
            const form = document.getElementById('donation-form');
            if (alertBox) alertBox.classList.add('hidden');
            if (simView) simView.classList.add('hidden');
            if (form) form.classList.remove('hidden');
        }, 300);
    }

    function handleModalBackdropClick(e) {
        if (e.target.id === 'donation-modal') {
            closeDonationModal();
        }
    }

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function selectAmount(amt, btn) {
        currentDonationAmount = amt;
        const customInput = document.getElementById('custom-amount');
        const totalDisplay = document.getElementById('display-total-amount');

        if (customInput) customInput.value = amt;
        if (totalDisplay) totalDisplay.innerText = formatRupiah(amt);

        const allBtns = document.querySelectorAll('.donation-btn');
        allBtns.forEach(b => {
            b.className = 'donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center';
        });

        btn.className = 'donation-btn py-2.5 px-2 rounded-xl border-2 border-[#0f382c] bg-[#0f382c]/10 text-xs font-bold text-[#0f382c] transition-all text-center shadow-xs';
    }

    function onCustomAmountChange(input) {
        const amt = parseInt(input.value) || 0;
        currentDonationAmount = amt;
        const totalDisplay = document.getElementById('display-total-amount');
        if (totalDisplay) totalDisplay.innerText = formatRupiah(amt);

        // Reset preset highlight
        const allBtns = document.querySelectorAll('.donation-btn');
        allBtns.forEach(b => {
            b.className = 'donation-btn py-2.5 px-2 rounded-xl border border-[#dadad7] bg-white text-xs font-semibold text-[#1b221f] hover:border-[#0f382c] hover:bg-[#0f382c]/5 transition-all text-center';
        });
    }

    function updatePaymentStyle() {
        const options = document.querySelectorAll('.payment-option');
        options.forEach(opt => {
            const radio = opt.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                opt.className = 'payment-option flex items-center justify-between p-2.5 rounded-xl border-2 border-[#0f382c] bg-white cursor-pointer shadow-xs';
            } else {
                opt.className = 'payment-option flex items-center justify-between p-2.5 rounded-xl border border-[#dadad7] bg-white cursor-pointer hover:border-[#0f382c]/60';
            }
        });
    }

    function showDonationSimulation(data) {
        const form = document.getElementById('donation-form');
        const simView = document.getElementById('donation-simulation-view');
        const simOrderId = document.getElementById('sim-order-id');
        const simTotal = document.getElementById('sim-total-amount');
        const simMethod = document.getElementById('sim-method-name');
        const qrisBox = document.getElementById('sim-qris-container');
        const vaBox = document.getElementById('sim-va-container');

        activeDonationOrderId = data.order_id;
        activeDonationData = data.donation;

        if (form) form.classList.add('hidden');
        if (simOrderId) simOrderId.innerText = data.order_id;
        if (simTotal) simTotal.innerText = formatRupiah(data.donation.amount);

        const method = data.donation.payment_method;
        if (method === 'qris') {
            if (simMethod) simMethod.innerText = 'QRIS Syariah (Semua Pembayaran)';
            if (qrisBox) qrisBox.classList.remove('hidden');
            if (vaBox) vaBox.classList.add('hidden');
        } else if (method === 'bsi_va') {
            if (simMethod) simMethod.innerText = 'BSI Virtual Account';
            if (qrisBox) qrisBox.classList.add('hidden');
            if (vaBox) vaBox.classList.remove('hidden');
        } else {
            if (simMethod) simMethod.innerText = 'Transfer Bank Syariah';
            if (qrisBox) qrisBox.classList.add('hidden');
            if (vaBox) vaBox.classList.remove('hidden');
        }

        if (simView) simView.classList.remove('hidden');
    }

    async function executeSimulateSettlement() {
        if (!activeDonationOrderId) return;
        const btn = document.getElementById('btn-simulate-complete');
        const simView = document.getElementById('donation-simulation-view');
        const alertBox = document.getElementById('donation-success-alert');
        const alertMsg = document.getElementById('donation-success-message');

        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span><span>Memproses Pelunasan...</span>';
        }

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const response = await fetch(`/donasi/simulasi-sukses/${activeDonationOrderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                }
            });

            const res = await response.json();
            if (res.success) {
                if (simView) simView.classList.add('hidden');
                if (alertBox) alertBox.classList.remove('hidden');
                if (alertMsg) {
                    alertMsg.innerText = 'Alhamdulillah! Pembayaran infaq sebesar ' + formatRupiah(res.donation.amount) + ' berhasil diverifikasi LUNAS (Order ID: ' + res.order_id + '). Data donasi telah terdata pada rekapitulasi.';
                }
                if (typeof showAppToast === 'function') {
                    showAppToast('Alhamdulillah, pembayaran donasi berhasil diselesaikan!');
                }
            } else {
                alert('Gagal memproses simulasi: ' + (res.message || 'Silakan coba lagi.'));
            }
        } catch (err) {
            console.error('Error simulation:', err);
            alert('Terjadi kendala saat memproses simulasi.');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">verified</span><span>Simulasikan Pembayaran Berhasil (Lunas)</span>';
            }
        }
    }

    async function handleDonationSubmit(e) {
        e.preventDefault();
        const form = document.getElementById('donation-form');
        const submitBtn = document.getElementById('btn-submit-donation');
        const alertBox = document.getElementById('donation-success-alert');
        const alertMsg = document.getElementById('donation-success-message');

        const formData = new FormData(form);

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerText = 'Memproses...';
        }

        try {
            const response = await fetch("{{ route('donations.store') }}", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Evaluasi apakah token valid dari Midtrans API resmi (bukan SNAP-MOCK dan snap SDK terload)
                const isRealMidtrans = !data.is_mock && data.snap_token && !data.snap_token.startsWith('SNAP-MOCK-') && typeof window.snap !== 'undefined';

                if (isRealMidtrans) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            form.classList.add('hidden');
                            if (alertBox) {
                                alertBox.classList.remove('hidden');
                                if (alertMsg) {
                                    alertMsg.innerText = 'Alhamdulillah, pembayaran donasi Anda telah berhasil diselesaikan! (Order ID: ' + (result.order_id || data.order_id) + ')';
                                }
                            }
                            if (typeof showAppToast === 'function') {
                                showAppToast('Alhamdulillah, donasi berhasil diterima!');
                            }
                        },
                        onPending: function(result) {
                            form.classList.add('hidden');
                            if (alertBox) {
                                alertBox.classList.remove('hidden');
                                if (alertMsg) {
                                    alertMsg.innerText = 'Menunggu pembayaran selesai. Silakan ikuti instruksi pembayaran yang tertera. (Order ID: ' + (result.order_id || data.order_id) + ')';
                                }
                            }
                        },
                        onError: function(result) {
                            alert('Pembayaran infaq tidak dapat diproses atau dibatalkan.');
                        },
                        onClose: function() {
                            form.classList.add('hidden');
                            if (alertBox) {
                                alertBox.classList.remove('hidden');
                                if (alertMsg) {
                                    alertMsg.innerText = 'Transaksi infaq tercatat dengan Order ID: ' + data.order_id + '. Anda dapat menyelesaikan pembayaran melalui Midtrans.';
                                }
                            }
                        }
                    });
                } else {
                    // Mode Simulasi Infaq Sandbox / Lokal Dev (Menghindari error pop-up 'Transaksi tidak ditemukan')
                    showDonationSimulation(data);
                }
            } else {
                alert('Terjadi kesalahan saat memproses donasi: ' + (data.message || 'Silakan coba lagi.'));
            }
        } catch (err) {
            form.submit();
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Lanjutkan Pembayaran Infaq';
            }
        }
    }
</script>
