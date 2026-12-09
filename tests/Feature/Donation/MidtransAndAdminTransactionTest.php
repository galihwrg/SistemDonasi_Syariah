<?php

namespace Tests\Feature\Donation;

use App\Models\Artwork;
use App\Models\Category;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransAndAdminTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_donation_and_receive_midtrans_snap_token(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Dakwah', 'slug' => 'dakwah']);
        $artwork = Artwork::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Karya Berkah',
            'slug' => 'karya-berkah',
            'image_path' => 'artworks/sample.jpg',
            'status' => 'approved',
        ]);

        $response = $this->postJson(route('donations.snap-token'), [
            'artwork_id' => $artwork->id,
            'amount' => 50000,
            'donor_name' => 'Fulan bin Fulan',
            'donor_contact' => 'fulan@dakwah.id',
            'prayer_message' => 'Semoga berkah selalu',
            'payment_method' => 'qris',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'order_id',
            'snap_token',
            'is_mock',
            'donation' => ['id', 'midtrans_order_id', 'amount', 'payment_status'],
        ]);

        $this->assertTrue($response->json('is_mock'));
        $this->assertStringStartsWith('SNAP-MOCK-', $response->json('snap_token'));

        $this->assertDatabaseHas('donations', [
            'artwork_id' => $artwork->id,
            'amount' => 50000,
            'payment_status' => 'pending',
            'payment_method' => 'qris',
        ]);
    }

    public function test_user_can_simulate_settlement_in_mock_mode(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Dakwah', 'slug' => 'dakwah']);
        $artwork = Artwork::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Karya Berkah Mock',
            'slug' => 'karya-berkah-mock',
            'image_path' => 'artworks/sample_mock.jpg',
            'status' => 'approved',
        ]);

        $donation = Donation::create([
            'artwork_id' => $artwork->id,
            'donor_name' => 'Muhsinin Simulator',
            'amount' => 25000,
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'INFAQ-20261130-SIMULATE01',
        ]);

        $response = $this->postJson(route('donations.simulate-settlement', $donation->midtrans_order_id));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'payment_status' => 'settlement',
            'order_id' => 'INFAQ-20261130-SIMULATE01',
        ]);

        $this->assertEquals('settlement', $donation->fresh()->payment_status);
        $this->assertNotNull($donation->fresh()->settled_at);
    }

    public function test_midtrans_webhook_updates_donation_status_to_settlement(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Dakwah', 'slug' => 'dakwah']);
        $artwork = Artwork::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Karya Berkah 2',
            'slug' => 'karya-berkah-2',
            'image_path' => 'artworks/sample2.jpg',
            'status' => 'approved',
        ]);

        $donation = Donation::create([
            'artwork_id' => $artwork->id,
            'donor_name' => 'Muhsinin',
            'amount' => 100000,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'pending',
            'midtrans_order_id' => 'INFAQ-20261130-TEST01',
        ]);

        $response = $this->postJson(route('api.midtrans.notification'), [
            'order_id' => $donation->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
        ]);

        $response->assertStatus(200);
        $this->assertEquals('settlement', $donation->fresh()->payment_status);
        $this->assertNotNull($donation->fresh()->settled_at);
    }

    public function test_admin_can_access_transactions_recap_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $regularUser = User::factory()->create(['role' => 'user']);

        // Non-admin dilarang akses
        $this->actingAs($regularUser)->get(route('admin.transactions.index'))->assertStatus(403);

        // Admin diizinkan akses
        $response = $this->actingAs($admin)->get(route('admin.transactions.index'));
        $response->assertStatus(200);
        $response->assertSee('Rekapitulasi Transaksi Donasi Umat');
        $response->assertSee('Total Dana Terhimpun');
    }
}
