<?php

namespace Tests\Unit;

use App\Models\Member;
use App\Models\Package;
use App\Services\Membership\MembershipPlan;
use App\Services\Membership\MonthlyPlan;
use App\Services\Membership\PersonalTrainerPlan;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class MembershipPlanTest extends TestCase
{
    private function package(array $attrs = []): Package
    {
        return new Package(array_merge([
            'name' => 'Test Paket',
            'duration_days' => 30,
            'price' => 150000,
            'plan_type' => 'monthly',
        ], $attrs));
    }

    private function member(array $attrs = []): Member
    {
        return new Member(array_merge(['name' => 'Test', 'status' => 'active'], $attrs));
    }

    public function test_factory_returns_monthly_plan(): void
    {
        $plan = MembershipPlan::fromPackage($this->package());

        $this->assertInstanceOf(MonthlyPlan::class, $plan);
        $this->assertSame('Bulanan', $plan->planName());
    }

    public function test_factory_returns_personal_trainer_plan(): void
    {
        $plan = MembershipPlan::fromPackage($this->package(['plan_type' => 'personal_trainer']));

        $this->assertInstanceOf(PersonalTrainerPlan::class, $plan);
        $this->assertSame('Personal Trainer', $plan->planName());
    }

    public function test_monthly_plan_price_and_end_date(): void
    {
        $start = Carbon::parse('2026-01-01');
        $plan = new MonthlyPlan($this->package(), $start);

        $this->assertSame(150000.0, $plan->finalPrice());
        $this->assertSame('2026-01-31', $plan->calculateEndDate()->toDateString());
    }

    public function test_personal_trainer_plan_adds_fee(): void
    {
        $plan = new PersonalTrainerPlan($this->package(['plan_type' => 'personal_trainer']), Carbon::today());

        // 150000 + 75000 biaya PT
        $this->assertSame(225000.0, $plan->finalPrice());
        $this->assertSame(3, $plan->sessionsPerWeek());
        $this->assertNotEmpty($plan->benefits());
    }

    public function test_can_access_active_member_within_period(): void
    {
        Carbon::setTestNow('2026-06-15');
        $plan = new MonthlyPlan($this->package(), Carbon::parse('2026-06-01'));

        $this->assertTrue($plan->canAccess($this->member()));
        $this->assertNull($plan->denialReason($this->member()));
        Carbon::setTestNow();
    }

    public function test_denies_inactive_member(): void
    {
        $plan = new MonthlyPlan($this->package(), Carbon::today());

        $this->assertFalse($plan->canAccess($this->member(['status' => 'inactive'])));
        $this->assertSame('Status member tidak aktif.', $plan->denialReason($this->member(['status' => 'inactive'])));
    }

    public function test_denies_expired_membership(): void
    {
        Carbon::setTestNow('2026-12-01');
        $plan = new MonthlyPlan($this->package(), Carbon::parse('2026-01-01')); // berakhir 31 Jan

        $this->assertFalse($plan->canAccess($this->member()));
        $this->assertSame('Membership sudah kedaluwarsa.', $plan->denialReason($this->member()));
        Carbon::setTestNow();
    }

    public function test_constructor_destructor_tracks_instances(): void
    {
        $before = MembershipPlan::activeInstances();
        $plan = new MonthlyPlan($this->package());
        $this->assertSame($before + 1, MembershipPlan::activeInstances());
        unset($plan);
        $this->assertSame($before, MembershipPlan::activeInstances());
    }
}
