<?php

namespace Tests\Feature;

use App\Models\DonationDistribution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DistributionGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_clickable_link_to_distribution_gallery(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Lihat Galeri Penyaluran Donasi');
        $response->assertSee(route('distributions.index'));
    }

    public function test_public_can_view_published_distributions_and_filter_by_category(): void
    {
        DonationDistribution::create([
            'title' => 'Bantuan Pendidikan Santri',
            'slug' => 'bantuan-pendidikan-santri',
            'category' => 'Pendidikan',
            'description' => 'Penyaluran Al-Quran dan alat tulis.',
            'location' => 'Bogor',
            'distribution_date' => '2026-11-20',
            'amount_disbursed' => 5000000,
            'image_path' => 'distributions/sample1.jpg',
            'is_published' => true,
        ]);

        DonationDistribution::create([
            'title' => 'Santunan Yatim Dhuafa',
            'slug' => 'santunan-yatim-dhuafa',
            'category' => 'Yatim Dhuafa',
            'description' => 'Santunan bulanan anak yatim.',
            'location' => 'Depok',
            'distribution_date' => '2026-11-22',
            'amount_disbursed' => 3000000,
            'image_path' => 'distributions/sample2.jpg',
            'is_published' => true,
        ]);

        DonationDistribution::create([
            'title' => 'Draft Penyaluran Rahasia',
            'slug' => 'draft-penyaluran-rahasia',
            'category' => 'Pendidikan',
            'description' => 'Belum dipublikasikan.',
            'location' => 'Jakarta',
            'distribution_date' => '2026-11-25',
            'amount_disbursed' => 1000000,
            'image_path' => 'distributions/sample3.jpg',
            'is_published' => false,
        ]);

        $response = $this->get(route('distributions.index'));
        $response->assertStatus(200);
        $response->assertSee('Bantuan Pendidikan Santri');
        $response->assertSee('Santunan Yatim Dhuafa');
        $response->assertDontSee('Draft Penyaluran Rahasia');

        $filtered = $this->get(route('distributions.index', ['kategori' => 'Pendidikan']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Bantuan Pendidikan Santri');
        $filtered->assertDontSee('Santunan Yatim Dhuafa');
    }

    public function test_non_admin_cannot_access_admin_distributions_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.distributions.index'))
            ->assertStatus(403);
    }

    public function test_admin_can_create_toggle_and_delete_distribution_gallery(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.distributions.store'), [
            'title' => 'Wakaf Sumur Bersih',
            'category' => 'Dakwah & Sarana Ibadah',
            'location' => 'Sukabumi, Jawa Barat',
            'distribution_date' => '2026-11-28',
            'amount_disbursed' => 15000000,
            'description' => 'Pembangunan fasilitas air bersih untuk masjid.',
            'photo' => UploadedFile::fake()->image('sumur.jpg'),
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.distributions.index'));
        $this->assertDatabaseHas('donation_distributions', [
            'title' => 'Wakaf Sumur Bersih',
            'category' => 'Dakwah & Sarana Ibadah',
            'amount_disbursed' => 15000000,
            'is_published' => true,
        ]);

        $distribution = DonationDistribution::first();
        Storage::disk('public')->assertExists($distribution->image_path);

        // Toggle publish status
        $this->actingAs($admin)
            ->patch(route('admin.distributions.toggle', $distribution))
            ->assertRedirect(route('admin.distributions.index'));
        $this->assertFalse($distribution->fresh()->is_published);

        // Delete distribution
        $this->actingAs($admin)
            ->delete(route('admin.distributions.destroy', $distribution))
            ->assertRedirect(route('admin.distributions.index'));
        $this->assertDatabaseMissing('donation_distributions', ['id' => $distribution->id]);
        Storage::disk('public')->assertMissing($distribution->image_path);
    }
}
