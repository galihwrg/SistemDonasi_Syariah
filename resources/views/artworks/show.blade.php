<x-layouts.app title="{{ $artwork->title }} — Kuantum Pelopor Indonesia" :hide-bottom-nav="true">

    {{-- Main Container: Responsive Grid on Desktop (Foto di Kiri, Detail & Aksi di Kanan) --}}
    <div class="px-4 md:px-8 py-5 pb-28 max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Foto Utama & Meta --}}
            <div class="lg:col-span-7 space-y-4">
                {{-- 1. Foto Card & Badges --}}
                <div class="relative bg-white rounded-2xl p-2.5 shadow-xs border border-[#c1c8c3]/40 overflow-hidden">
                    <div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-[#eeeeeb]">
                        @php
                            $imgUrl = filter_var($artwork->image_path, FILTER_VALIDATE_URL) 
                                ? $artwork->image_path 
                                : asset('storage/' . $artwork->image_path);
                        @endphp
                        <img alt="{{ $artwork->title }}"
                             class="w-full h-full object-cover rounded-xl transition-transform duration-300"
                             id="main-photo"
                             src="{{ $imgUrl }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 pointer-events-none"></div>
                        
                        {{-- Top Badges --}}
                        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5 z-10">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#0f382c]/90 backdrop-blur-md text-white text-[10px] md:text-xs shadow-xs border border-[#c1ecda]/20 font-medium">
                                <span class="material-symbols-outlined text-[13px]">hd</span>
                                Ultra HD 4K
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/95 backdrop-blur-md text-[#0f382c] text-[10px] md:text-xs shadow-xs border border-[#c1c8c3]/40 font-medium">
                                <span class="material-symbols-outlined text-[#735c00] text-[13px]" style="font-variation-settings: 'FILL' 1;">mosque</span>
                                {{ $artwork->category->name ?? 'Karya Dakwah' }}
                            </span>
                        </div>
                    </div>

                    {{-- Quick Meta under image --}}
                    <div class="pt-3 px-2 flex items-center justify-between text-[#717975] text-xs font-medium">
                        <span class="flex items-center gap-1.5 text-xs">
                            <span class="material-symbols-outlined text-[15px] text-[#735c00]" style="font-variation-settings: 'FILL' 1;">verified</span>
                            Lisensi Bebas Wakaf
                        </span>
                        <div class="flex items-center gap-4">
                            <span>{{ $artwork->dimensions ?? '3840 x 2160 px' }}</span>
                            @php
                                $isLiked = $artwork->isLikedBy(auth()->id(), session()->getId());
                                $likesCount = $artwork->likes()->count();
                                $isSaved = auth()->check() && auth()->user()->savedArtworks->contains($artwork->id);
                            @endphp
                            <button type="button"
                                    onclick="toggleArtworkLike({{ $artwork->id }}, this)"
                                    data-liked="{{ $isLiked ? 'true' : 'false' }}"
                                    class="like-btn flex items-center gap-1 text-xs font-semibold {{ $isLiked ? 'text-rose-600' : 'text-[#717975] hover:text-rose-600' }} transition-colors"
                                    title="Sukai Karya Ini">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' {{ $isLiked ? '1' : '0' }};">favorite</span>
                                <span class="like-count">{{ $likesCount }}</span>
                            </button>
                            <button type="button"
                                    onclick="toggleBookmark({{ $artwork->id }}, this)"
                                    data-artwork-id="{{ $artwork->id }}"
                                    data-saved="{{ $isSaved ? 'true' : 'false' }}"
                                    class="bookmark-btn flex items-center gap-1 text-xs font-semibold {{ $isSaved ? 'text-[#735c00]' : 'text-[#717975] hover:text-[#0f382c]' }} transition-colors"
                                    title="Simpan ke Koleksi">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' {{ $isSaved ? '1' : '0' }};">bookmark</span>
                                <span>{{ $isSaved ? 'Tersimpan' : 'Simpan' }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons on Desktop (Di bawah foto) --}}
                <div class="hidden lg:flex items-center gap-3 bg-white p-3.5 rounded-2xl border border-[#c1c8c3]/40 shadow-xs">
                    <a href="{{ route('artworks.download', $artwork->slug) }}"
                       class="px-5 py-3 rounded-xl border border-[#c1c8c3]/60 flex items-center gap-2 text-[#0f382c] bg-white hover:bg-[#f4f4f1] active:scale-95 transition-all text-xs font-bold shadow-xs"
                       title="Unduh Resolusi Asli">
                        <span class="material-symbols-outlined text-lg">download</span>
                        <span>Unduh Resolusi Asli</span>
                    </a>
                    <button type="button"
                            onclick="openDonationModal()"
                            class="flex-1 py-3 px-4 rounded-xl bg-[#0f382c] hover:bg-[#1a5c44] text-white text-xs font-bold active:scale-98 transition-all flex items-center justify-center gap-2 shadow-sm border border-[#ffe088]/30">
                        <span class="material-symbols-outlined text-lg text-[#fed65b]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
                        <span>Beri Donasi & Infaq Dakwah</span>
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan: Detail & Deskripsi Karya --}}
            <div class="lg:col-span-5 space-y-4">
                {{-- 2. Title & Kontributor Header Card --}}
                <article class="bg-white rounded-2xl p-5 shadow-xs border border-[#c1c8c3]/40 flex flex-col gap-4">
            {{-- Metrics Banner --}}
            <div class="border-b border-[#c1c8c3]/20 pb-3 flex flex-col gap-2">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-[#f4f4f1] border border-[#c1c8c3]/30 mb-1">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-[#0f382c] flex items-center justify-center text-[#ffe088] shrink-0">
                            <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] text-[#717975] uppercase tracking-wide font-medium">Terkumpul</span>
                            <span class="text-[12px] font-bold text-[#0f382c]">
                                Rp {{ number_format($totalDonation, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    <div class="h-6 w-px bg-[#c1c8c3]/40"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-[#eeeeeb] flex items-center justify-center text-[#0f382c] shrink-0">
                            <span class="material-symbols-outlined text-[14px]">download</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] text-[#717975] uppercase tracking-wide font-medium">Telah Diunduh</span>
                            <span class="text-[12px] font-bold text-[#0f382c]">
                                {{ number_format($artwork->download_count ?? 0, 0, ',', '.') }} Unduhan
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1 text-[#735c00] text-[11px] font-bold uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">eco</span>
                        Sedekah Jariyah Visual
                    </span>
                    <time class="text-[#717975] text-[11px]">
                        {{ $artwork->created_at ? $artwork->created_at->translatedFormat('d F Y') : '12 Maret 2026' }}
                    </time>
                </div>

                <h1 class="font-serif text-xl text-[#0f382c] font-bold leading-snug tracking-tight">
                    {{ $artwork->title }}
                </h1>
                <p class="text-[#414845] text-xs leading-relaxed">
                    Dokumentasi visual ketenangan dan perjumpaan hati umat beriman. Dipersembahkan sebagai wakaf visual &amp; sarana sedekah jariyah dakwah Islam.
                </p>
            </div>

            {{-- Profil Pengunggah / Kontributor --}}
            <div class="flex items-center gap-3 bg-[#f4f4f1] p-2.5 rounded-xl border border-[#c1c8c3]/20">
                @if ($artwork->user && $artwork->user->avatar)
                    <img src="{{ asset('storage/' . $artwork->user->avatar) }}" alt="{{ $artwork->user->name }}" class="w-10 h-10 rounded-full object-cover border border-[#d4af37]/60 shrink-0">
                @else
                    <div class="w-10 h-10 rounded-full bg-[#0f382c] flex items-center justify-center text-[#ffe088] border border-[#d4af37]/60 text-xs font-bold shrink-0">
                        {{ strtoupper(substr($artwork->user->name ?? 'KP', 0, 2)) }}
                    </div>
                @endif
                <div class="flex flex-col flex-grow min-w-0">
                    <div class="flex items-center gap-1">
                        <span class="text-xs text-[#0f382c] font-semibold truncate">{{ $artwork->user->name ?? 'Kuantum Media Relawan' }}</span>
                        <span class="material-symbols-outlined text-[#735c00] text-xs shrink-0" style="font-variation-settings: 'FILL' 1;">verified</span>
                    </div>
                    <span class="text-[#717975] text-[10px] capitalize">
                        {{ $artwork->user->user_type ?? 'Umum' }} • Kontributor Dakwah Terverifikasi
                    </span>
                </div>
            </div>

            {{-- Narasi Hikmah --}}
            @if ($artwork->narration)
                <div class="flex flex-col gap-2.5 text-[#414845] text-xs leading-relaxed">
                    <h2 class="font-serif text-sm text-[#0f382c] font-semibold">Refleksi &amp; Narasi Hikmah</h2>
                    <p class="whitespace-pre-line">{{ $artwork->narration }}</p>
                </div>
            @endif

            {{-- Box Kutipan Al-Qur'an / Hadits --}}
            @if ($artwork->quran_reference || $artwork->quran_arabic)
                <div class="bg-[#f4f4f1] border-l-4 border-[#0f382c] p-3.5 rounded-r-xl flex flex-col gap-2 mt-1">
                    <div class="flex items-center gap-1.5 text-[#0f382c] text-[10px] uppercase tracking-wider font-bold">
                        <span class="material-symbols-outlined text-[#735c00] text-sm" style="font-variation-settings: 'FILL' 1;">menu_book</span>
                        {{ $artwork->quran_reference ?? 'Al-Qur\'an Al-Karim' }}
                    </div>
                    @if ($artwork->quran_arabic)
                        <p class="text-right font-serif text-base text-[#0f382c] leading-loose pt-1 tracking-wide" dir="rtl" lang="ar">
                            {{ $artwork->quran_arabic }}
                        </p>
                    @endif
                    @if ($artwork->quran_translation)
                        <p class="text-[#414845] text-[11px] italic leading-relaxed pt-1 border-t border-[#c1c8c3]/30">
                            "{{ $artwork->quran_translation }}"
                        </p>
                    @endif
                </div>
            @endif
        </article>

                {{-- Navigasi Balik --}}
                <div class="flex items-center justify-between px-1 pt-2">
                    <a href="{{ route('jelajah') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#0f382c] hover:underline">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Kembali ke Galeri Jelajah
                    </a>
                    <a href="{{ route('home') }}" class="text-xs text-[#717975] hover:text-[#0f382c]">
                        Ke Beranda
                    </a>
                </div>

                {{-- Bagian Komentar (Wajib Login) --}}
                <section class="bg-white rounded-2xl p-5 border border-[#c1c8c3]/40 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-serif font-bold text-base text-[#1a1c1b] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] text-[#0f382c]">forum</span>
                            <span>Komentar &amp; Apresiasi ({{ $artwork->comments()->count() }})</span>
                        </h3>
                    </div>

                    @if (session('success'))
                        <div class="p-3 rounded-xl bg-[#c1ecda]/50 border border-[#a6d0be] text-[#002117] text-xs font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    @auth
                        <form action="{{ route('artworks.comments.store', $artwork) }}" method="POST" class="space-y-2.5">
                            @csrf
                            <textarea name="body" rows="2" required maxlength="1000"
                                      placeholder="Tulis komentar atau doa kebaikan untuk karya ini..."
                                      class="w-full p-3 text-xs rounded-xl border border-[#dadad7] bg-[#f9f9f6] focus:outline-none focus:ring-1 focus:ring-[#0f382c] focus:border-[#0f382c] resize-none"></textarea>
                            @error('body')
                                <p class="text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl bg-[#0f382c] hover:bg-[#1a5c44] text-white text-xs font-semibold transition-colors">
                                    Kirim Komentar
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="p-4 rounded-xl bg-[#f9f9f6] border border-[#dadad7]/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-[#5c6460]">
                                Silakan masuk ke akun Anda terlebih dahulu untuk memberikan komentar pada karya ini.
                            </p>
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 rounded-xl bg-[#0f382c] hover:bg-[#1a5c44] text-white text-xs font-semibold text-center shrink-0 transition-colors">
                                Masuk untuk Berkomentar
                            </a>
                        </div>
                    @endauth

                    <div class="space-y-3 pt-1">
                        @forelse ($artwork->comments()->with('user')->get() as $comment)
                            <div class="p-3 rounded-xl bg-[#f9f9f6] border border-[#dadad7]/50 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-[#0f382c] text-white text-[10px] font-bold flex items-center justify-center">
                                            {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="text-xs font-bold text-[#1b221f]">{{ $comment->user->name ?? 'Pengguna' }}</span>
                                        <span class="text-[10px] text-[#717975]">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if (auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->isAdmin()))
                                        <form action="{{ route('artworks.comments.destroy', $comment) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[10px] text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                                <p class="text-xs text-[#414845] leading-relaxed pl-8">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-[#717975] text-center py-2">Belum ada komentar. Jadilah yang pertama memberikan apresiasi!</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>

    {{-- Sticky Floating Bottom Bar (Hanya tampil di mobile < lg) --}}
    <div class="lg:hidden fixed bottom-0 left-0 right-0 max-w-md mx-auto w-full z-50 bg-[#f9f9f6] border-t border-[#dadad7] shadow-[0_-4px_16px_rgba(0,0,0,0.08)] px-4 pt-2.5 pb-3 flex flex-col">
        <div class="flex items-center gap-2.5 w-full">
            {{-- Tombol Unduh 1-Klik --}}
            <a href="{{ route('artworks.download', $artwork->slug) }}"
               class="w-12 h-11 rounded-xl border border-[#c1c8c3]/60 flex items-center justify-center text-[#0f382c] bg-white hover:bg-[#f4f4f1] active:scale-95 transition-all shrink-0 shadow-xs"
               title="Unduh Foto Resolusi Tinggi (Gratis Bebas Wakaf)">
                <span class="material-symbols-outlined text-xl">download</span>
            </a>

            {{-- Tombol Buka Pop-Up Infaq Donasi --}}
            <button type="button"
                    onclick="openDonationModal()"
                    class="flex-1 h-11 rounded-xl bg-[#0f382c] hover:bg-[#1a5c44] text-white text-xs font-semibold active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-sm border border-[#ffe088]/30">
                <span class="material-symbols-outlined text-base text-[#fed65b]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
                <span class="tracking-wide">Infaq &amp; Donasi Dakwah</span>
            </button>
        </div>
        <div class="flex justify-center items-center">
            <div class="w-32 h-1 bg-[#1a1c1b]/20 rounded-full mx-auto mt-2"></div>
        </div>
    </div>

    {{-- Pop-Up Bottom Sheet Infaq & Donasi Apresiasi Karya (Komponen Reusable) --}}
    <x-donation-modal :artwork="$artwork" :img-url="$imgUrl" />

    <script>
        async function toggleArtworkLike(artworkId, btn) {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const response = await fetch(`/karya/${artworkId}/like`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token || ''
                    }
                });
                const data = await response.json();
                if (data.success) {
                    const icon = btn.querySelector('.material-symbols-outlined');
                    const countEl = btn.querySelector('.like-count');
                    if (countEl) countEl.innerText = data.likes_count;
                    if (data.liked) {
                        btn.classList.remove('text-[#717975]');
                        btn.classList.add('text-rose-600');
                        if (icon) icon.style.fontVariationSettings = "'FILL' 1";
                    } else {
                        btn.classList.remove('text-rose-600');
                        btn.classList.add('text-[#717975]');
                        if (icon) icon.style.fontVariationSettings = "'FILL' 0";
                    }
                }
            } catch (e) {
                console.error('Gagal memproses like:', e);
            }
        }
    </script>

</x-layouts.app>
