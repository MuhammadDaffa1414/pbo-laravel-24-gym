<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $stats = [
                'members' => Member::count(),
                'active_subscriptions' => Subscription::where('status', 'active')
                    ->where('end_date', '>=', now()->toDateString())->count(),
                'checkins_today' => Checkin::whereDate('checked_in_at', today())->count(),
                'members_inside' => Checkin::where('status', 'in')->count(),
                'revenue' => Payment::where('status', 'paid')->sum('amount'),
                'expiring' => Subscription::where('status', 'active')
                    ->whereBetween('end_date', [today(), today()->addDays(7)])->count(),
            ];

            $recentCheckins = Checkin::with('member')->latest('checked_in_at')->limit(10)->get();
            $expiringSubs = Subscription::with('member', 'package')
                ->where('status', 'active')
                ->whereBetween('end_date', [today(), today()->addDays(7)])
                ->orderBy('end_date')->get();

            return view('dashboard', compact('stats', 'recentCheckins', 'expiringSubs'));
        }

        $member = $user->member;
        $mySubscriptions = $member ? $member->subscriptions()->with('package')->latest()->get() : collect();
        $myCheckins = $member ? $member->checkins()->latest('checked_in_at')->limit(10)->get() : collect();
        $myPayments = $member ? $member->payments()->latest('paid_at')->limit(10)->get() : collect();

        return view('member.dashboard', compact('member', 'mySubscriptions', 'myCheckins', 'myPayments'));
    }
}
