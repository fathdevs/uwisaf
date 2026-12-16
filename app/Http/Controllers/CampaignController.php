<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        return view('campaigns.index', [
            'campaigns' => Campaign::latest()->paginate(9),
        ]);
    }

    public function show(Campaign $campaign): View
    {
        $campaign->load(['paidDonations' => fn ($q) => $q->latest()->take(10)]);

        return view('campaigns.show', [
            'campaign' => $campaign,
            'related' => Campaign::where('id', '!=', $campaign->id)
                ->where('category', $campaign->category)
                ->take(3)
                ->get(),
        ]);
    }
}
