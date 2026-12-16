<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'campaign_id', 'donor_name', 'donor_email', 'donor_phone',
        'amount', 'message', 'is_anonymous', 'status', 'payment_method', 'reference',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function displayName(): string
    {
        return $this->is_anonymous ? 'Donatur Baik' : $this->donor_name;
    }
}
