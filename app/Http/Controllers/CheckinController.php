<?php

namespace App\Http\Controllers;

use App\Exceptions\GymException;
use App\Models\Checkin;
use App\Models\Member;
use App\Services\GymService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckinController extends Controller
{
    public function __construct(private GymService $gym) {}

    public function index(Request $request)
    {
        $query = Checkin::with('member')->latest('checked_in_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('member', function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('member_code', 'like', "%{$q}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $checkins = $query->paginate(15)->withQueryString();
        $inside = Checkin::where('status', 'in')->with('member')->get();

        return view('checkins.index', compact('checkins', 'inside'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('checkins.create', compact('members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', Rule::exists('members', 'id')],
        ]);

        $member = Member::findOrFail($data['member_id']);

        try {
            $this->gym->checkIn($member);
        } catch (GymException $e) {
            return back()->withErrors(['member_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('checkins.index')->with('success', "Check-in {$member->name} berhasil.");
    }

    public function checkout(Checkin $checkin)
    {
        try {
            $this->gym->checkOut($checkin);
        } catch (GymException $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }

        return back()->with('success', 'Check-out berhasil.');
    }
}
