<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function create(Campaign $campaign): View
    {
        return view('donations.create', ['campaign' => $campaign]);
    }

    public function store(Request $request, Campaign $campaign)
    {
        // Nominal dikirim terformat ("250.000") — ambil digit saja
        $request->merge(['amount' => preg_replace('/\D/', '', (string) $request->input('amount'))]);

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:10000000000'],
            'donor_name' => ['required', 'string', 'max:100'],
            'donor_email' => ['nullable', 'email', 'max:150'],
            'donor_phone' => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:500'],
            'is_anonymous' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', 'in:qris,va_bsi,va_bca,va_mandiri,va_bri'],
        ]);

        $data['campaign_id'] = $campaign->id;
        $data['status'] = 'pending';
        $data['payment_method'] = $data['payment_method'] ?? 'va_bsi';
        $data['reference'] = 'UWS-'.now()->format('ymd').'-'.strtoupper(substr(uniqid(), -6));

        $donation = Donation::create($data);

        return redirect()->route('donations.pay', $donation->reference);
    }

    public function pay(string $reference): View
    {
        $donation = Donation::where('reference', $reference)->with('campaign')->firstOrFail();

        return view('donations.pay', ['donation' => $donation]);
    }

    public function settle(Request $request, string $reference)
    {
        $donation = Donation::where('reference', $reference)->firstOrFail();

        if ($donation->status === 'pending') {
            $donation->update(['status' => 'paid']);
            $donation->campaign->increment('collected_amount', $donation->amount);
        }

        return redirect()->route('donations.show', $donation->reference);
    }

    public function show(string $reference): View
    {
        $donation = Donation::where('reference', $reference)->with('campaign')->firstOrFail();

        return view('donations.success', ['donation' => $donation]);
    }
}
