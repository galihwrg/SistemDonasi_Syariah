<?php

namespace App\Http\Controllers;

use App\Models\DonationDistribution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DistributionGalleryController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = $request->query('kategori');

        $query = DonationDistribution::where('is_published', true)
            ->orderByDesc('distribution_date')
            ->orderByDesc('created_at');

        if ($selectedCategory && in_array($selectedCategory, DonationDistribution::CATEGORIES, true)) {
            $query->where('category', $selectedCategory);
        }

        $distributions = $query->paginate(9)->withQueryString();

        $totalDisbursed = DonationDistribution::where('is_published', true)->sum('amount_disbursed');
        $totalActivities = DonationDistribution::where('is_published', true)->count();

        return view('distributions.index', [
            'distributions' => $distributions,
            'categories' => DonationDistribution::CATEGORIES,
            'selectedCategory' => $selectedCategory,
            'totalDisbursed' => $totalDisbursed,
            'totalActivities' => $totalActivities,
        ]);
    }
}
