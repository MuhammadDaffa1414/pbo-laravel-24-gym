<?php

namespace App\Services\Membership;

/**
 * Paket membership dengan sesi Personal Trainer.
 * Override extraFee() untuk menambah biaya PT, dan menambah
 * method khusus sessionsPerWeek() yang tidak dimiliki MonthlyPlan
 * (contoh polimorphism: method yang hanya ada di subclass).
 */
final class PersonalTrainerPlan extends MembershipPlan
{
    /** Static & Final: konstanta biaya & benefit PT. */
    private const PT_FEE = 75000.0;
    private const PT_SESSIONS_PER_WEEK = 3;

    public function planName(): string
    {
        return 'Personal Trainer';
    }

    protected function durationDays(): int
    {
        return (int) $this->package()->duration_days;
    }

    protected function basePrice(): float
    {
        return (float) $this->package()->price;
    }

    /** Method overriding: menambah biaya jasa personal trainer. */
    protected function extraFee(): float
    {
        return self::PT_FEE;
    }

    /** Method khusus subclass — tidak ada di MonthlyPlan. */
    public function sessionsPerWeek(): int
    {
        return self::PT_SESSIONS_PER_WEEK;
    }

    /** Daftar benefit plan — contoh method overriding yang memperkaya perilaku. */
    public function benefits(): array
    {
        return [
            'Akses gym penuh',
            self::PT_SESSIONS_PER_WEEK . ' sesi personal trainer per minggu',
            'Program latihan personal',
        ];
    }
}
