<?php

namespace App\Services\Membership;

use App\Models\Member;

/**
 * Kontrak kemampuan akses gym untuk sebuah membership plan.
 * Diimplementasikan oleh MembershipPlan (abstract class).
 */
interface AccessCheckInterface
{
    /**
     * Apakah member boleh masuk gym saat ini?
     */
    public function canAccess(Member $member): bool;

    /**
     * Alasan penolakan akses, atau null jika diizinkan.
     */
    public function denialReason(Member $member): ?string;
}
