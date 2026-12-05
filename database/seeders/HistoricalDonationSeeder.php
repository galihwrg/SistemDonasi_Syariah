<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Donation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class HistoricalDonationSeeder extends Seeder
{
    /**
     * Seed data simulasi historis donatur 5 tahun terakhir (2022-2026)
     * untuk kebutuhan pengujian skala & demonstrasi sidang skripsi.
     */
    public function run(): void
    {
        $artworkIds = Artwork::where('status', 'approved')->pluck('id')->all();

        if (empty($artworkIds)) {
            $artworkIds = Artwork::pluck('id')->all();
        }

        if (empty($artworkIds)) {
            $this->command?->warn('Tidak ada karya dakwah di database. Jalankan DatabaseSeeder terlebih dahulu.');
            return;
        }

        $donorNames = [
            'Hamba Allah', 'Ahmad Fauzi', 'Siti Aminah', 'Muhammad Rizky',
            'Nurul Hidayah', 'Budi Santoso', 'Dewi Sartika', 'Hasan Basri',
            'Fatimah Az-Zahra', 'Umar Faruq', 'Aisyah Putri', 'Yusuf Mansur',
            'Khadijah Rahma', 'Ibrahim Malik', 'Zainab Karimah',
        ];

        $prayers = [
            'Semoga menjadi amal jariyah yang terus mengalir pahalanya.',
            'Barakallahu fiikum, semoga dakwah visual semakin luas manfaatnya.',
            'Titip doa untuk kesehatan dan keberkahan keluarga kami.',
            'Semoga Allah membalas kebaikan para relawan dan kontributor.',
            'Infaq ikhlas untuk kemajuan syiar Islam dan pendidikan umat.',
        ];

        $amounts = [10000, 25000, 50000, 100000, 150000, 250000, 500000];
        $methods = ['qris', 'bsi_va', 'bank_transfer'];

        $startYear = (int) date('Y') - 4; // 5 tahun terakhir (misal 2022 s.d. 2026)
        $endYear = (int) date('Y');
        $createdCount = 0;

        for ($year = $startYear; $year <= $endYear; $year++) {
            // 12 transaksi per tahun (total 60 transaksi lintas 5 tahun)
            for ($month = 1; $month <= 12; $month++) {
                $day = rand(1, 28);
                $date = Carbon::create($year, $month, $day, rand(7, 21), rand(0, 59), 0);

                // Jangan buat tanggal di masa depan jika di tahun berjalan
                if ($date->isFuture()) {
                    $date = now()->subDays(rand(1, 14));
                }

                $orderId = 'INFAQ-' . $date->format('Ymd') . '-HIST' . strtoupper(Str::random(4));

                if (Donation::where('midtrans_order_id', $orderId)->exists()) {
                    continue;
                }

                $donation = new Donation([
                    'artwork_id' => $artworkIds[array_rand($artworkIds)],
                    'donor_name' => $donorNames[array_rand($donorNames)],
                    'donor_contact' => 'donatur.' . strtolower(Str::random(5)) . '@contoh.id',
                    'prayer_message' => $prayers[array_rand($prayers)],
                    'amount' => $amounts[array_rand($amounts)],
                    'midtrans_order_id' => $orderId,
                    'payment_method' => $methods[array_rand($methods)],
                    'payment_status' => 'settlement',
                    'is_royalty_settled' => true,
                    'settled_at' => $date,
                ]);
                $donation->created_at = $date;
                $donation->updated_at = $date;
                $donation->save();

                $createdCount++;
            }
        }

        $this->command?->info("Berhasil menambahkan {$createdCount} data transaksi donatur historis 5 tahun terakhir ({$startYear}-{$endYear}).");
    }
}
