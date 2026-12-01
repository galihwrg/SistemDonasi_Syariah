<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationDistribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $distributions = DonationDistribution::orderByDesc('distribution_date')
            ->orderByDesc('created_at')
            ->paginate(10);

        $totalActivities = DonationDistribution::count();
        $totalDisbursed = DonationDistribution::sum('amount_disbursed');
        $publishedCount = DonationDistribution::where('is_published', true)->count();

        return view('admin.distributions.index', [
            'distributions' => $distributions,
            'categories' => DonationDistribution::CATEGORIES,
            'totalActivities' => $totalActivities,
            'totalDisbursed' => $totalDisbursed,
            'publishedCount' => $publishedCount,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:' . implode(',', DonationDistribution::CATEGORIES)],
            'location' => ['required', 'string', 'max:150'],
            'distribution_date' => ['required', 'date'],
            'amount_disbursed' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul kegiatan penyaluran wajib diisi.',
            'category.required' => 'Kategori penyaluran wajib dipilih.',
            'location.required' => 'Lokasi penyaluran wajib diisi.',
            'distribution_date.required' => 'Tanggal penyaluran wajib diisi.',
            'amount_disbursed.required' => 'Nominal dana tersalurkan wajib diisi.',
            'description.required' => 'Laporan ringkas kegiatan wajib diisi.',
            'photo.required' => 'Foto dokumentasi di lokasi wajib diunggah.',
            'photo.image' => 'File dokumentasi harus berupa gambar (JPG, PNG, WEBP).',
        ]);

        $path = $request->file('photo')->store('distributions', 'public');

        DonationDistribution::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'category' => $validated['category'],
            'location' => $validated['location'],
            'distribution_date' => $validated['distribution_date'],
            'amount_disbursed' => (int) $validated['amount_disbursed'],
            'description' => $validated['description'],
            'image_path' => $path,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.distributions.index')
            ->with('success', 'Dokumentasi penyaluran bantuan donasi berhasil ditambahkan.');
    }

    public function togglePublish(DonationDistribution $distribution): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $distribution->update([
            'is_published' => !$distribution->is_published,
        ]);

        $statusLabel = $distribution->is_published ? 'dipublikasikan' : 'disembunyikan (draft)';

        return redirect()->route('admin.distributions.index')
            ->with('success', "Status dokumentasi \"{$distribution->title}\" berhasil {$statusLabel}.");
    }

    public function destroy(DonationDistribution $distribution): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        if ($distribution->image_path && Storage::disk('public')->exists($distribution->image_path)) {
            Storage::disk('public')->delete($distribution->image_path);
        }

        $distribution->delete();

        return redirect()->route('admin.distributions.index')
            ->with('success', 'Dokumentasi penyaluran donasi berhasil dihapus.');
    }
}
