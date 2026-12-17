<?php

namespace App\Http\Controllers;

use App\Exceptions\GymException;
use App\Models\Member;
use App\Models\Package;
use App\Models\Subscription;
use App\Services\GymService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function __construct(private GymService $gym) {}

    public function index(Request $request)
    {
        $query = Subscription::with('member', 'package')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $subscriptions = $query->paginate(10)->withQueryString();

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $packages = Package::orderBy('price')->get();

        return view('subscriptions.create', compact('members', 'packages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', Rule::exists('members', 'id')],
            'package_id' => ['required', Rule::exists('packages', 'id')],
            'start_date' => ['required', 'date'],
        ]);

        $package = Package::findOrFail($data['package_id']);
        $member = Member::findOrFail($data['member_id']);

        try {
            $this->gym->subscribe($member, $package, Carbon::parse($data['start_date']));
        } catch (GymException $e) {
            return back()->withErrors(['member_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('subscriptions.index')->with('success', 'Langganan berhasil dibuat.');
    }

    public function destroy(Subscription $subscription)
    {
        try {
            $this->gym->cancelSubscription($subscription);
        } catch (GymException $e) {
            return back()->withErrors(['subscription' => $e->getMessage()]);
        }

        return redirect()->route('subscriptions.index')->with('success', 'Langganan dibatalkan.');
    }
}
