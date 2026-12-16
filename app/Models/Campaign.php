<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'sector', 'excerpt', 'description',
        'target_amount', 'collected_amount', 'image', 'is_featured', 'ends_at',
    ];

    protected $casts = [
        'ends_at' => 'date',
    ];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function paidDonations(): HasMany
    {
        return $this->hasMany(Donation::class)->where('status', 'paid');
    }

    public function progressPercent(): float
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return min(100, round($this->collected_amount / $this->target_amount * 100, 1));
    }

    public function donorCount(): int
    {
        return $this->paidDonations()->distinct('donor_name')->count('donor_name');
    }
}
