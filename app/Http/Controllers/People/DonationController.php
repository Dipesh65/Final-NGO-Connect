<?php

namespace App\Http\Controllers\People;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationHasPayment;
use App\Models\User;
use App\Notifications\DonationReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index()
    {
        $ngos = User::where('role_id', 1)->where('verified', true)->get();
        $donations = Donation::where('user_id', Auth::id())->with(['ngo', 'payments'])->paginate(10);
        return view('people.donations.index', compact('ngos', 'donations'));
    }

    public function showPaymentForm(Request $request)
    {
        $request->validate([
            'ngo_id' => 'required|exists:users,id',
            'donation_amount' => 'required|numeric|min:10',
            'payment_method' => 'required|in:esewa',
        ]);

        $ngo = User::where('role_id', 1)->findOrFail($request->ngo_id);
        if (!$ngo->verified) {
            return redirect()->back()->with('error', 'This NGO is not verified to accept donations.');
        }

        if ($request->payment_method === 'esewa') {
            return view('people.donations.payment', [
                'total' => $request->donation_amount,
                'ngo_id' => $request->ngo_id,
                'donation_amount' => $request->donation_amount,
                'payment_method' => $request->payment_method,
            ]);
        }

        // return $this->storeDonation($request);
    }

    public function paymentSuccess(Request $request)
    {
        Donation::create([
            'user_id' => auth()->id(),
            'ngo_id' => $request->ngo_id,
            'donation_amount' => $request->donation_amount,
            'status' => 'completed',
            // 'payment_method' => $request->payment_method,
        ]);

        // return view('people.donations.success')->with('message', 'Thank you for your donation!');
        return view('people.donations.index');
    }

}
