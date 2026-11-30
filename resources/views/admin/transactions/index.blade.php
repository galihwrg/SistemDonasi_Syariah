<x-layouts.admin title="Rekapitulasi Transaksi Donasi Umat — Kuantum Pelopor Indonesia">

    {{-- ================= HEADER SECTION ================= --}}
    <div class="relative overflow-hidden bg-[#F4F4F1] rounded-2xl border border-[#C1C8C3]/30 p-6 md:p-8 mb-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#c1ecda] text-[#002117] border border-[#a6d0be]">
                    <span class="material-symbols-outlined text-[14px]">account_balance_wallet</span>
                    <span>Transparansi Keuangan Syariah</span>
                </span>
                <h1 class="font-serif-heading text-2xl md:text-3xl font-bold text-[#002218] tracking-tight">
                    Rekapitulasi Transaksi Donasi Umat
                </h1>
                <p class="text-sm text-[#414845] leading-relaxed">
                    Seluruh arus dana infaq dan donasi apresiasi karya dakwah yang masuk melalui gerbang pembayaran Midtrans.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button type="button"
                        onclick="window.print()"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#C1C8C3]/60 hover:bg-[#E8E8E5] text-[#002218] font-semibold text-xs md:text-sm shadow-2xs transition-all active:scale-95">
                    <span class="material-symbols-outlined text-base">print</span>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ================= STATS OVERVIEW CARDS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {{-- Card 1: Total Dana Terkumpul --}}
        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#0F382C] text-[#FED65B] flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[24px]">savings</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Total Dana Terhimpun</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    Rp {{ number_format($totalSettledAmount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Card 2: Transaksi Berhasil --}}
        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#c1ecda] text-[#002117] flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[24px]">check_circle</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Transaksi Sukses (Settlement)</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    {{ number_format($totalSettledCount, 0, ',', '.') }} Transaksi
                </span>
            </div>
        </div>

        {{-- Card 3: Transaksi Pending --}}
        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[24px]">pending</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Menunggu Pembayaran</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    {{ number_format($totalPendingCount, 0, ',', '.') }} Transaksi
                </span>
            </div>
        </div>

        {{-- Card 4: Total Muhsinin / Donatur --}}
        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 shadow-xs">
                <span class="material-symbols-outlined text-[24px]">groups</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Total Muhsinin Unik</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    {{ number_format($totalDonorsCount, 0, ',', '.') }} Donatur
                </span>
            </div>
        </div>
    </div>

    {{-- ================= FILTER TABS & SEARCH BAR ================= --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        {{-- Status Filter Tabs --}}
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1 lg:pb-0">
            <a href="{{ route('admin.transactions.index', array_filter(['q' => $searchQuery])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ empty($statusFilter) ? 'bg-[#0F382C] text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                Semua Transaksi
            </a>
            <a href="{{ route('admin.transactions.index', array_filter(['status' => 'settlement', 'q' => $searchQuery])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $statusFilter === 'settlement' ? 'bg-[#0F382C] text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                Berhasil (Settlement)
            </a>
            <a href="{{ route('admin.transactions.index', array_filter(['status' => 'pending', 'q' => $searchQuery])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $statusFilter === 'pending' ? 'bg-[#0F382C] text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                Menunggu (Pending)
            </a>
            <a href="{{ route('admin.transactions.index', array_filter(['status' => 'cancel', 'q' => $searchQuery])) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $statusFilter === 'cancel' ? 'bg-[#0F382C] text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                Dibatalkan / Kadaluarsa
            </a>
        </div>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="relative w-full lg:w-80">
            @if ($statusFilter)
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[18px]">search</span>
            <input type="text"
                   name="q"
                   value="{{ $searchQuery }}"
                   placeholder="Cari donatur / ID Order Midtrans..."
                   class="w-full bg-white border border-[#C1C8C3]/60 rounded-xl py-2 pl-10 pr-4 text-xs text-gray-900 focus:outline-none focus:border-[#0F382C] focus:ring-1 focus:ring-[#0F382C] shadow-2xs">
        </form>
    </div>

    {{-- ================= TRANSACTIONS DATA TABLE ================= --}}
    <div class="bg-white rounded-2xl border border-[#C1C8C3]/30 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F4F4F1] border-b border-[#C1C8C3]/30 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3.5 px-4">Order ID &amp; Tanggal</th>
                        <th class="py-3.5 px-4">Donatur (Muhsinin)</th>
                        <th class="py-3.5 px-4">Karya / Program Dakwah</th>
                        <th class="py-3.5 px-4">Nominal</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4 text-center">Status Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#C1C8C3]/20">
                    @forelse ($donations as $donation)
                        <tr class="hover:bg-gray-50 transition-colors">
                            {{-- Order ID & Waktu --}}
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-gray-900 block text-xs">
                                    {{ $donation->midtrans_order_id }}
                                </span>
                                <span class="text-[10.5px] text-gray-500 block mt-0.5">
                                    {{ $donation->created_at->format('d M Y, H:i') }} WIB
                                </span>
                            </td>

                            {{-- Donatur & Pesan Doa --}}
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900 block text-xs">
                                    {{ $donation->donor_name }}
                                </span>
                                @if ($donation->donor_contact)
                                    <span class="text-[10px] text-gray-500 block">
                                        {{ $donation->donor_contact }}
                                    </span>
                                @endif
                                @if ($donation->prayer_message)
                                    <p class="text-[10.5px] italic text-[#735C00] bg-amber-50/80 px-2 py-0.5 rounded-md mt-1 border border-amber-200/50 max-w-xs">
                                        "{{ $donation->prayer_message }}"
                                    </p>
                                @endif
                            </td>

                            {{-- Karya / Program --}}
                            <td class="py-3.5 px-4">
                                @if ($donation->artwork)
                                    <a href="{{ route('artworks.show', $donation->artwork->slug) }}" target="_blank" class="font-medium text-[#0F382C] hover:underline flex items-center gap-1">
                                        <span class="truncate max-w-[200px]">{{ $donation->artwork->title }}</span>
                                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                                    </a>
                                    <span class="text-[10px] text-gray-400 block mt-0.5">
                                        Karya: {{ $donation->artwork->user->name ?? 'Kontributor' }}
                                    </span>
                                @else
                                    <span class="font-medium text-gray-800">Infaq Operasional Dakwah Visual</span>
                                @endif
                            </td>

                            {{-- Nominal --}}
                            <td class="py-3.5 px-4 font-serif-heading font-bold text-sm text-[#0F382C]">
                                Rp {{ number_format($donation->amount, 0, ',', '.') }}
                            </td>

                            {{-- Metode Bayar --}}
                            <td class="py-3.5 px-4">
                                @if ($donation->payment_method === 'qris')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="material-symbols-outlined text-[12px]">qr_code_2</span> QRIS
                                    </span>
                                @elseif ($donation->payment_method === 'bsi_va')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="material-symbols-outlined text-[12px]">account_balance</span> BSI VA
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                        <span class="material-symbols-outlined text-[12px]">credit_card</span> Bank Transfer
                                    </span>
                                @endif
                            </td>

                            {{-- Status Transaksi --}}
                            <td class="py-3.5 px-4 text-center">
                                @if ($donation->payment_status === 'settlement')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-[#c1ecda] text-[#002117] border border-[#a6d0be]">
                                        <span class="material-symbols-outlined text-[13px]">check_circle</span> Berhasil
                                    </span>
                                @elseif ($donation->payment_status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="material-symbols-outlined text-[13px]">hourglass_empty</span> Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-red-100 text-red-700 border border-red-200">
                                        <span class="material-symbols-outlined text-[13px]">cancel</span> Batal / Expired
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 space-y-2">
                                <span class="material-symbols-outlined text-4xl text-gray-300">receipt_long</span>
                                <p class="text-xs font-semibold text-gray-600">Belum Ada Transaksi Donasi Ditemukan</p>
                                <p class="text-[11px] text-gray-400">Data donasi yang masuk melalui sistem Midtrans akan tercatat di sini secara otomatis.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($donations->hasPages())
            <div class="p-4 border-t border-[#C1C8C3]/20 bg-[#F4F4F1]">
                {{ $donations->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
