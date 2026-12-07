<?php

use App\Http\Controllers\Admin\CurationController;
use App\Http\Controllers\Admin\DistributionController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\ArtworkInteractionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\DistributionGalleryController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrayerTimeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Akses Bebas dengan Layout Mobile)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jelajah', [ExploreController::class, 'index'])->name('jelajah');
Route::get('/koleksi', [CollectionController::class, 'index'])->name('koleksi');
Route::get('/penyaluran-donasi', [DistributionGalleryController::class, 'index'])->name('distributions.index');
Route::post('/koleksi/toggle', [CollectionController::class, 'toggle'])->name('collections.toggle');
Route::get('/waktu-salat', [PrayerTimeController::class, 'index'])->name('waktu-salat');
Route::get('/api/waktu-salat', [PrayerTimeController::class, 'api'])->name('api.waktu-salat');
Route::get('/karya/{slug}', [ArtworkController::class, 'show'])->name('artworks.show');
Route::get('/karya/{slug}/unduh', [ArtworkController::class, 'download'])->name('artworks.download');
Route::post('/karya/{artwork}/like', [ArtworkInteractionController::class, 'toggleLike'])->name('artworks.like');
Route::post('/donasi', [DonationController::class, 'store'])->name('donations.store');
Route::post('/donasi/snap-token', [DonationController::class, 'getSnapToken'])->name('donations.snap-token');
Route::post('/donasi/simulasi-sukses/{orderId}', [DonationController::class, 'simulateSettlement'])->name('donations.simulate-settlement');
Route::post('/api/midtrans/notification', [DonationController::class, 'handleWebhook'])->name('api.midtrans.notification');

/*
|--------------------------------------------------------------------------
| Guest Routes (Belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Khusus Pengguna Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/unggah', [ArtworkController::class, 'create'])->name('unggah');
    Route::post('/unggah', [ArtworkController::class, 'store'])->name('artworks.store');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profil/postingan', [ArtworkController::class, 'myArtworks'])->name('artworks.my');
    Route::delete('/karya/{artwork}', [ArtworkController::class, 'destroy'])->name('artworks.destroy');
    Route::post('/karya/{artwork}/komentar', [ArtworkInteractionController::class, 'storeComment'])->name('artworks.comments.store');
    Route::delete('/komentar/{comment}', [ArtworkInteractionController::class, 'destroyComment'])->name('artworks.comments.destroy');
    Route::post('/profil/verifikasi', [ProfileController::class, 'submitVerification'])->name('profile.verify');
    Route::post('/profil/rekening', [ProfileController::class, 'storeBankAccount'])->name('profile.bank.store');
    Route::patch('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Kurasi Foto & Konfirmasi Verifikasi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        abort_unless(auth()->user()->isAdmin(), 403);
        return redirect()->route('admin.curation.index');
    })->name('dashboard');

    // Kurasi & Antrean Moderasi Foto Karya Umat (Issue #10)
    Route::get('/kurasi', [CurationController::class, 'index'])->name('curation.index');
    Route::post('/kurasi/{artwork}/approve', [CurationController::class, 'approve'])->name('curation.approve');
    Route::post('/kurasi/{artwork}/reject', [CurationController::class, 'reject'])->name('curation.reject');

    // Verifikasi Dokumen Identitas Kontributor KTM/KTP (Issue #11)
    Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verification.index');
    Route::post('/verifikasi/{verification}/approve', [VerificationController::class, 'approve'])->name('verification.approve');
    Route::post('/verifikasi/{verification}/reject', [VerificationController::class, 'reject'])->name('verification.reject');
    Route::delete('/pengguna/{user}', [VerificationController::class, 'destroyUser'])->name('users.destroy');

    // Rekap Data Transaksi Donasi Umat (Issue #16)
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');

    // Galeri Dokumentasi Penyaluran Bantuan Donasi (Issue #17)
    Route::get('/penyaluran', [DistributionController::class, 'index'])->name('distributions.index');
    Route::post('/penyaluran', [DistributionController::class, 'store'])->name('distributions.store');
    Route::patch('/penyaluran/{distribution}/toggle', [DistributionController::class, 'togglePublish'])->name('distributions.toggle');
    Route::delete('/penyaluran/{distribution}', [DistributionController::class, 'destroy'])->name('distributions.destroy');

    // Lihat Galeri Desktop Admin (Stitch)
    Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
});
