<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Category;
use App\Models\ContributorVerification;
use App\Models\Donation;
use App\Models\DonationDistribution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComprehensiveRoutesAndSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Category $category;
    private Artwork $artwork;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Test']);
        $this->user = User::factory()->create(['role' => 'user', 'name' => 'Galih Kontributor']);
        $this->category = Category::create(['name' => 'Arsitektur', 'slug' => 'arsitektur']);

        $this->artwork = Artwork::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'title' => 'Kebersamaan Subuh di Masjid',
            'slug' => 'kebersamaan-subuh-di-masjid',
            'narration' => 'Narasi hikmah tentang ukhuwah dan ketenangan subuh.',
            'quran_reference' => 'QS. Al-Hujurat: 10',
            'image_path' => 'artworks/test.jpg',
            'status' => 'approved',
        ]);

        Donation::create([
            'artwork_id' => $this->artwork->id,
            'donor_name' => 'Hamba Allah',
            'donor_contact' => 'hamba@contoh.id',
            'amount' => 50000,
            'midtrans_order_id' => 'INFAQ-20261207-TEST99',
            'payment_method' => 'qris',
            'payment_status' => 'settlement',
            'settled_at' => now(),
        ]);

        ContributorVerification::create([
            'user_id' => $this->user->id,
            'id_type' => 'ktm',
            'id_number' => '065120001',
            'campus_name' => 'Universitas Pakuan',
            'document_path' => 'verifications/ktm.jpg',
            'status' => 'pending',
        ]);

        DonationDistribution::create([
            'user_id' => $this->admin->id,
            'title' => 'Penyaluran Al-Quran',
            'slug' => 'penyaluran-al-quran',
            'category' => 'Pendidikan',
            'description' => 'Penyaluran mushaf untuk santri.',
            'location' => 'Bogor',
            'distribution_date' => now()->toDateString(),
            'amount_disbursed' => 2000000,
            'image_path' => 'distributions/sample.jpg',
            'is_published' => true,
        ]);
    }

    public function test_all_public_routes_and_search_filters_work_without_error(): void
    {
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('jelajah'))->assertStatus(200);
        $this->get(route('jelajah', ['q' => 'kebersamaan', 'kategori' => 'arsitektur', 'sort' => 'terpopuler']))->assertStatus(200);
        $this->get(route('jelajah', ['q' => 'hujurat', 'sort' => 'terlama']))->assertStatus(200);
        $this->get(route('artworks.show', $this->artwork->slug))->assertStatus(200);
        $this->get(route('koleksi'))->assertStatus(200);
        $this->get(route('waktu-salat'))->assertStatus(200);
        $this->get(route('distributions.index'))->assertStatus(200);
        $this->get(route('distributions.index', ['kategori' => 'Pendidikan']))->assertStatus(200);
    }

    public function test_all_authenticated_user_routes_work_without_error(): void
    {
        $this->actingAs($this->user)->get(route('unggah'))->assertStatus(200);
        $this->actingAs($this->user)->get(route('profile'))->assertStatus(200);
        $this->actingAs($this->user)->get(route('artworks.my'))->assertStatus(200);
    }

    public function test_all_admin_routes_including_gallery_search_and_sorts_work_without_error(): void
    {
        // Admin Galeri (termasuk pencarian ?q=keber yang sebelumnya error Unknown column 'description')
        $this->actingAs($this->admin)
            ->get(route('admin.gallery.index', ['q' => 'keber']))
            ->assertStatus(200)
            ->assertSee('Kebersamaan Subuh di Masjid');

        $this->actingAs($this->admin)
            ->get(route('admin.gallery.index', ['q' => 'ukhuwah', 'kategori' => 'arsitektur', 'sort' => 'terpopuler']))
            ->assertStatus(200);

        $this->actingAs($this->admin)
            ->get(route('admin.gallery.index', ['q' => 'Galih', 'sort' => 'donasi']))
            ->assertStatus(200);

        $this->actingAs($this->admin)
            ->get(route('admin.gallery.index', ['sort' => 'terlama']))
            ->assertStatus(200);

        // Admin Kurasi + Search & Filter
        $this->actingAs($this->admin)
            ->get(route('admin.curation.index', ['q' => 'kebersamaan', 'status' => 'approved']))
            ->assertStatus(200);

        // Admin Verifikasi + Search & Filter
        $this->actingAs($this->admin)
            ->get(route('admin.verification.index', ['q' => 'Pakuan', 'status' => 'pending']))
            ->assertStatus(200);

        // Admin Transaksi + Search & Filter
        $this->actingAs($this->admin)
            ->get(route('admin.transactions.index', ['q' => 'INFAQ', 'status' => 'settlement', 'method' => 'qris']))
            ->assertStatus(200);

        // Admin Penyaluran
        $this->actingAs($this->admin)
            ->get(route('admin.distributions.index'))
            ->assertStatus(200);
    }
}
