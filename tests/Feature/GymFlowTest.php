<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Services\GymService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GymFlowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
    }

    private function memberWithSubscription(): Member
    {
        $package = Package::create([
            'name' => 'Bulanan', 'duration_days' => 30, 'price' => 150000,
            'plan_type' => 'monthly',
        ]);
        $member = Member::create([
            'member_code' => 'MB-T001', 'name' => 'Test Member', 'status' => 'active',
        ]);
        Subscription::create([
            'member_id' => $member->id, 'package_id' => $package->id,
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDays(30)->toDateString(),
            'price' => 150000, 'status' => 'active',
        ]);

        return $member;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/members')->assertRedirect(route('login'));
    }

    public function test_admin_can_access_members_page(): void
    {
        $this->actingAs($this->admin());
        $this->get('/members')->assertOk();
    }

    public function test_member_cannot_access_admin_pages(): void
    {
        $user = User::create([
            'name' => 'Member', 'email' => 'm@test.com',
            'password' => bcrypt('password'), 'role' => 'member',
        ]);
        $this->actingAs($user);
        $this->get('/members')->assertForbidden();
    }

    public function test_checkin_via_service_creates_record_and_log(): void
    {
        $member = $this->memberWithSubscription();
        $checkin = app(GymService::class)->checkIn($member);

        $this->assertSame('in', $checkin->status);
        $this->assertDatabaseHas('checkins', ['member_id' => $member->id, 'status' => 'in']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'checkin', 'member_id' => $member->id]);
    }

    public function test_checkin_without_subscription_throws(): void
    {
        $member = Member::create(['member_code' => 'MB-T002', 'name' => 'No Sub', 'status' => 'active']);

        $this->expectException(\App\Exceptions\NoActiveMembershipException::class);
        app(GymService::class)->checkIn($member);
    }

    public function test_duplicate_checkin_throws(): void
    {
        $member = $this->memberWithSubscription();
        $gym = app(GymService::class);
        $gym->checkIn($member);

        $this->expectException(\App\Exceptions\DuplicateCheckinException::class);
        $gym->checkIn($member);
    }

    public function test_subscribe_uses_plan_price_and_end_date(): void
    {
        $member = Member::create(['member_code' => 'MB-T003', 'name' => 'Sub Test', 'status' => 'active']);
        $package = Package::create([
            'name' => 'PT', 'duration_days' => 30, 'price' => 300000,
            'plan_type' => 'personal_trainer',
        ]);

        $sub = app(GymService::class)->subscribe($member, $package, today());

        // PersonalTrainerPlan: 300000 + 75000 fee
        $this->assertSame(375000.0, (float) $sub->price);
        $this->assertSame(today()->addDays(30)->toDateString(), $sub->end_date->toDateString());
    }
}
