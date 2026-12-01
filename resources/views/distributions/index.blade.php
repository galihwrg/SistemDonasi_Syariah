<x-layouts.app title="Galeri Penyaluran Donasi — Kuantum Pelopor Indonesia">

    <div class="px-4 md:px-8 py-6 max-w-6xl mx-auto space-y-6 pb-24">

        {{-- Header & Ringkasan Transparansi --}}
        <section class="relative rounded-3xl overflow-hidden bg-[#0f382c] text-white p-6 md:p-8 shadow-md border border-[#00392b]">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="max-w-2xl space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-medium text-[#c1ecda]">
                        <span class="material-symbols-outlined text-[14px] text-[#ffe088]">verified</span>
                        Transparansi Penyaluran Amanah
                    </span>
                    <h1 class="font-serif text-xl md:text-3xl font-bold text-white leading-tight">
                        Galeri Penyaluran Bantuan Donasi
                    </h1>
                    <p class="text-xs md:text-sm text-[#99d2bd] leading-relaxed">
                        Dokumentasi nyata penyaluran dana infaq dan wakaf umat kepada penerima manfaat di lapangan oleh tim Kuantum Pelopor Indonesia.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 flex items-center gap-6 shrink-0">
                    <div>
                        <span class="text-[10px] text-[#c1ecda] block">Total Dana Tersalurkan</span>
                        <span class="font-serif text-lg md:text-xl font-bold text-[#ffe088]">
                            Rp {{ number_format($totalDisbursed, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="h-8 w-px bg-white/20"></div>
                    <div>
                        <span class="text-[10px] text-[#c1ecda] block">Kegiatan</span>
                        <span class="font-serif text-lg md:text-xl font-bold text-white">
                            {{ $totalActivities }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Filter Kategori Penyaluran --}}
        <section class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
            <a href="{{ route('distributions.index') }}"
               class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-colors border {{ !$selectedCategory ? 'bg-[#0f382c] text-white border-[#0f382c]' : 'bg-white text-[#414845] border-[#dadad7] hover:border-[#0f382c]' }}">
                Semua Penyaluran
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('distributions.index', ['kategori' => $cat]) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-colors border {{ $selectedCategory === $cat ? 'bg-[#0f382c] text-white border-[#0f382c]' : 'bg-white text-[#414845] border-[#dadad7] hover:border-[#0f382c]' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </section>

        {{-- Grid Galeri Dokumentasi --}}
        @if ($distributions->isEmpty())
            <div class="bg-white rounded-2xl border border-[#dadad7]/80 p-10 text-center space-y-2">
                <span class="material-symbols-outlined text-4xl text-[#c1c8c3]">volunteer_activism</span>
                <p class="font-serif font-bold text-base text-[#1b221f]">Belum ada dokumentasi penyaluran</p>
                <p class="text-xs text-[#5c6460]">
                    Dokumentasi foto penyaluran bantuan untuk kategori ini akan segera diperbarui oleh tim kami.
                </p>
            </div>
        @else
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($distributions as $item)
                    <article class="bg-white rounded-2xl border border-[#dadad7]/80 overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col">
                        <div class="relative aspect-[4/3] bg-[#f4f4f1] overflow-hidden">
                            <img src="{{ asset('storage/' . $item->image_path) }}"
                                 alt="{{ $item->title }}"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#0f382c]/90 backdrop-blur-md text-white text-[10px] font-semibold border border-white/20">
                                {{ $item->category }}
                            </span>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-[11px] text-[#717975]">
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                        {{ $item->distribution_date->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="font-bold text-[#0f382c]">
                                        Rp {{ number_format($item->amount_disbursed, 0, ',', '.') }}
                                    </span>
                                </div>

                                <h2 class="font-serif font-bold text-base text-[#1b221f] leading-snug">
                                    {{ $item->title }}
                                </h2>

                                <p class="text-xs text-[#414845] leading-relaxed">
                                    {{ $item->description }}
                                </p>
                            </div>

                            <div class="pt-2 border-t border-[#dadad7]/50 flex items-center gap-1.5 text-[11px] text-[#5c6460]">
                                <span class="material-symbols-outlined text-[15px] text-[#8c733e]">location_on</span>
                                <span class="truncate">{{ $item->location }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            @if ($distributions->hasPages())
                <div class="pt-4">
                    {{ $distributions->links() }}
                </div>
            @endif
        @endif

        <div class="pt-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0f382c] hover:underline">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>

</x-layouts.app>
