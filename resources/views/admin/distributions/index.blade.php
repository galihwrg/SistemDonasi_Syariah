<x-layouts.admin title="Kelola Galeri Penyaluran Bantuan — Kuantum Pelopor Indonesia">

    {{-- ================= HEADER SECTION ================= --}}
    <div class="relative overflow-hidden bg-[#F4F4F1] rounded-2xl border border-[#C1C8C3]/30 p-6 md:p-8 mb-8 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#c1ecda] text-[#002117] border border-[#a6d0be]">
                    <span class="material-symbols-outlined text-[14px]">volunteer_activism</span>
                    <span>Transparansi Penyaluran Bantuan</span>
                </span>
                <h1 class="font-serif-heading text-2xl md:text-3xl font-bold text-[#002218] tracking-tight">
                    Dokumentasi Penyaluran Donasi Umat
                </h1>
                <p class="text-sm text-[#414845] leading-relaxed">
                    Unggah foto dokumentasi lapangan penyaluran bantuan donasi ke penerima manfaat agar donatur dapat melihat bukti nyata penyaluran secara amanah.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('distributions.index') }}" target="_blank"
                   class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#C1C8C3]/60 hover:bg-[#E8E8E5] text-[#002218] font-semibold text-xs md:text-sm shadow-2xs transition-all">
                    <span class="material-symbols-outlined text-base">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ================= ALERTS ================= --}}
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-[#c1ecda]/50 border border-[#a6d0be] text-[#002117] text-sm font-medium flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[#0F382C]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm space-y-1">
            <p class="font-bold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <span>Gagal menyimpan dokumentasi:</span>
            </p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ================= STATS OVERVIEW CARDS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#0F382C] text-[#FED65B] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]">payments</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Total Dana Disalurkan</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    Rp {{ number_format($totalDisbursed, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#0F382C] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]">photo_camera</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Total Kegiatan Terdokumentasi</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    {{ $totalActivities }} Kegiatan
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#C1C8C3]/30 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-[#735c00] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]">public</span>
            </div>
            <div>
                <span class="text-xs text-[#717975] font-medium block">Tampil di Galeri Publik</span>
                <span class="font-serif-heading text-xl font-bold text-[#002218] block mt-0.5">
                    {{ $publishedCount }} Publikasi
                </span>
            </div>
        </div>
    </div>

    {{-- ================= MAIN GRID: FORM INPUT & LIST RIWAYAT ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Kolom Kiri: Form Upload Dokumentasi Penyaluran --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#C1C8C3]/40 p-6 shadow-xs">
            <h2 class="font-serif-heading text-lg font-bold text-[#002218] mb-1">Tambah Dokumentasi Penyaluran</h2>
            <p class="text-xs text-[#717975] mb-5">Lengkapi data kegiatan dan foto bukti penyaluran di lapangan.</p>

            <form action="{{ route('admin.distributions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Judul Kegiatan Penyaluran</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Penyaluran Wakaf Al-Quran & Alat Tulis Santri"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#dadad7] focus:outline-none focus:ring-1 focus:ring-[#0F382C] focus:border-[#0F382C]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Kategori Penyaluran</label>
                        <select name="category" required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#dadad7] bg-white focus:outline-none focus:ring-1 focus:ring-[#0F382C]">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Tanggal Penyaluran</label>
                        <input type="date" name="distribution_date" value="{{ old('distribution_date', date('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#dadad7] focus:outline-none focus:ring-1 focus:ring-[#0F382C]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Lokasi Penerima Manfaat</label>
                        <input type="text" name="location" value="{{ old('location') }}" required
                               placeholder="Contoh: Pesantren Darul Ilmi, Bogor"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#dadad7] focus:outline-none focus:ring-1 focus:ring-[#0F382C]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Dana Tersalurkan (Rp)</label>
                        <input type="number" name="amount_disbursed" value="{{ old('amount_disbursed', 0) }}" min="0" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#dadad7] focus:outline-none focus:ring-1 focus:ring-[#0F382C]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Foto Dokumentasi di Lokasi</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required
                           class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0F382C]/10 file:text-[#0F382C] hover:file:bg-[#0F382C]/20 cursor-pointer border border-[#dadad7] rounded-xl p-1.5">
                    <p class="text-[11px] text-[#717975] mt-1">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1b221f] mb-1.5">Laporan Ringkas / Rincian Bantuan</label>
                    <textarea name="description" rows="3" required
                              placeholder="Tuliskan rincian bantuan yang diserahkan dan penerima manfaat..."
                              class="w-full p-3 text-sm rounded-xl border border-[#dadad7] focus:outline-none focus:ring-1 focus:ring-[#0F382C]">{{ old('description') }}</textarea>
                </div>

                <label class="flex items-center gap-2 text-xs text-[#1b221f] cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" checked class="rounded text-[#0F382C] focus:ring-[#0F382C]">
                    <span>Langsung publikasikan ke Galeri Penyaluran Publik</span>
                </label>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#0F382C] hover:bg-[#1a5c44] text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[18px]">upload</span>
                    <span>Simpan Dokumentasi Penyaluran</span>
                </button>
            </form>
        </div>

        {{-- Kolom Kanan: Tabel Riwayat Penyaluran --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#C1C8C3]/40 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E8E8E4] flex items-center justify-between">
                <h2 class="font-serif-heading text-base font-bold text-[#002218]">Riwayat Dokumentasi Penyaluran</h2>
                <span class="text-xs text-[#717975]">{{ $distributions->total() }} Total Data</span>
            </div>

            @if ($distributions->isEmpty())
                <div class="p-10 text-center text-sm text-[#717975]">
                    <span class="material-symbols-outlined text-4xl text-[#C1C8C3] mb-2 block">photo_library</span>
                    Belum ada dokumentasi penyaluran bantuan yang diunggah.
                </div>
            @else
                <div class="divide-y divide-[#E8E8E4]">
                    @foreach ($distributions as $item)
                        <div class="p-5 flex flex-col sm:flex-row gap-4 items-start">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}"
                                 class="w-full sm:w-28 h-24 object-cover rounded-xl border border-[#E8E8E4] shrink-0 bg-[#F4F4F1]">

                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#c1ecda]/60 text-[#0F382C]">
                                        {{ $item->category }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $item->is_published ? 'Publik' : 'Draft' }}
                                    </span>
                                    <span class="text-[11px] text-[#717975]">
                                        {{ $item->distribution_date->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="font-serif-heading font-bold text-sm text-[#002218] leading-snug">
                                    {{ $item->title }}
                                </h3>

                                <p class="text-xs text-[#414845] line-clamp-2">{{ $item->description }}</p>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 pt-1 text-[11px] text-[#5c6460]">
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                                        {{ $item->location }}
                                    </span>
                                    <span class="font-semibold text-[#0F382C]">
                                        Rp {{ number_format($item->amount_disbursed, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex sm:flex-col gap-2 shrink-0">
                                <form action="{{ route('admin.distributions.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-[#dadad7] text-xs font-medium text-[#1b221f] hover:bg-[#F4F4F1] transition-colors">
                                        {{ $item->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.distributions.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus dokumentasi penyaluran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-red-200 text-xs font-medium text-red-700 hover:bg-red-50 transition-colors w-full">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($distributions->hasPages())
                    <div class="px-6 py-4 border-t border-[#E8E8E4]">
                        {{ $distributions->links() }}
                    </div>
                @endif
            @endif
        </div>

    </div>

</x-layouts.admin>
