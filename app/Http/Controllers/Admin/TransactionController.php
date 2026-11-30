<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Tampilkan rekapitulasi data transaksi donasi umat bagi administrator.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user() && $request->user()->isAdmin(), 403, 'Akses khusus administrator.');

        $statusFilter = $request->query('status'); // settlement, pending, cancel
        $searchQuery = $request->query('q');

        $query = Donation::with(['artwork.user'])->latest();

        // Filter status
        if ($statusFilter && in_array($statusFilter, ['settlement', 'pending', 'cancel', 'expired'])) {
            $query->where('payment_status', $statusFilter);
        }

        // Pencarian nama donatur atau midtrans order id
        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('donor_name', 'like', "%{$searchQuery}%")
                  ->orWhere('midtrans_order_id', 'like', "%{$searchQuery}%")
                  ->orWhere('donor_contact', 'like', "%{$searchQuery}%");
            });
        }

        $donations = $query->paginate(15)->withQueryString();

        // Kartu statistik ringkasan keuangan
        $totalSettledAmount = Donation::where('payment_status', 'settlement')->sum('amount');
        $totalSettledCount = Donation::where('payment_status', 'settlement')->count();
        $totalPendingCount = Donation::where('payment_status', 'pending')->count();
        $totalDonorsCount = Donation::where('payment_status', 'settlement')->distinct('donor_contact')->count('donor_contact');

        return view('admin.transactions.index', compact(
            'donations',
            'statusFilter',
            'searchQuery',
            'totalSettledAmount',
            'totalSettledCount',
            'totalPendingCount',
            'totalDonorsCount'
        ));
    }
}
