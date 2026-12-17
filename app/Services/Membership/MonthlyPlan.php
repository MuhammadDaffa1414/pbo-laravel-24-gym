<?php

namespace App\Services\Membership;

/**
 * Paket membership bulanan standar.
 * Tidak ada biaya tambahan di luar harga paket.
 */
final class MonthlyPlan extends MembershipPlan
{
    public function planName(): string
    {
        return 'Bulanan';
    }

    protected function durationDays(): int
    {
        return (int) $this->package()->duration_days;
    }

    protected function basePrice(): float
    {
        return (float) $this->package()->price;
    }
}
