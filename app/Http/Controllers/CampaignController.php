<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Campaign::distinct()->pluck('category')->unique()->values()->all();
        $category = (string) $request->string('kategori');
        $sort = (string) $request->string('urutkan');

        $campaigns = Campaign::query()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('excerpt', 'like', '%'.$request->string('q').'%')))
            ->when(in_array($category, $categories, true), fn ($q) => $q->where('category', $category))
            ->when($sort === 'progres', fn ($q) => $q->orderByDesc('collected_amount'))
            ->when($sort === 'segera', fn ($q) => $q->whereNotNull('ends_at')->orderBy('ends_at'))
            ->when(! in_array($sort, ['progres', 'segera'], true), fn ($q) => $q->latest())
            ->paginate(9)
            ->withQueryString();

        return view('campaigns.index', [
            'campaigns' => $campaigns,
            'categories' => $categories,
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
