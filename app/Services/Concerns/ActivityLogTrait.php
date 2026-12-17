<?php

namespace App\Services\Concerns;

use App\Models\ActivityLog;

/**
 * Trait untuk mencatat aktivitas bisnis ke tabel activity_logs.
 * Digunakan oleh GymService (dan bisa dipakai class lain).
 */
trait ActivityLogTrait
{
    /**
     * Catat satu aktivitas. Kegagalan logging tidak boleh
     * menghentikan proses bisnis utama.
     */
    protected function recordActivity(string $action, ?int $memberId = null, ?string $description = null): void
    {
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'member_id' => $memberId,
                'action' => $action,
                'description' => $description,
            ]);
        } catch (\Throwable) {
            // Logging bersifat non-kritis; abaikan error agar flow utama tidak terganggu.
        }
    }
}
