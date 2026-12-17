<?php

namespace App\Http\Controllers;

use App\Exceptions\GymException;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\GymService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(private GymService $gym) {}

    public function index(Request $request)
    {
        $query = Payment::with('member', 'subscription.package')->latest('paid_at');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('member', function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('member_code', 'like', "%{$q}%");
            });
        }
        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(10)->withQueryString();
        $totalPaid = Payment::where('status', 'paid')->sum('amount');
        $totalPending = Payment::where('status', 'pending')->sum('amount');

        return view('payments.index', compact('payments', 'totalPaid', 'totalPending'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $subscriptions = Subscription::with('member', 'package')->where('status', 'active')->get();

        return view('payments.create', compact('members', 'subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', Rule::exists('members', 'id')],
            'subscription_id' => ['nullable', Rule::exists('subscriptions', 'id')],
            'amount' => ['required', 'numeric', 'min:0'],
            'method' => ['required', Rule::in(['cash', 'transfer', 'qris'])],
            'paid_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['paid', 'pending'])],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->gym->recordPayment($data);
        } catch (GymException $e) {
            return back()->withErrors(['amount' => $e->getMessage()])->withInput();
        }

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Pembayaran dihapus.');
    }
}
