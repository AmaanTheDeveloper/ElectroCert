<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\Ticket;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class SubscriptionController extends Controller
{
    // Fake Payment page view
    public function showPaymentForm($plan_id) {
        $user = auth()->user();
        
        // Agar user ka KOI BHI plan active hai aur expire nahi hua to block karo
        if ($user->status === 'active' && $user->plan_expiry && \Carbon\Carbon::parse($user->plan_expiry)->isFuture()) {
            
            // user sub status check 
            $anyActiveSub = Subscription::where('user_id', $user->id) ->where('status', 'active')->where('ends_at', '>', now())->first();
                                         
            if ($anyActiveSub) {
                return redirect()->route('plan')->with('error', 'You already have a plan active! You cannot purchase a new plan until it is Expired.');
            }
        }

        $plan = Plan::findOrFail($plan_id);
        return view('user.payment', compact('plan'));
    }

    // Fake Payment Process 
    public function processPayment(Request $request) {
        $plan = Plan::findOrFail($request->plan_id);
        $user = auth()->user();

        // again confirmation check
        if ($user->status === 'active' && $user->plan_expiry && \Carbon\Carbon::parse($user->plan_expiry)->isFuture()) {
            $anyActiveSub = Subscription::where('user_id', $user->id) ->where('status', 'active')->where('ends_at', '>', now())->first();
            if ($anyActiveSub) {
                return redirect()->route('plan');
            }
        }

        // save record in payment table
        $payment = Payment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'transaction_id' => 'TXN-' . strtoupper(Str::random(8)),
            'amount' => $plan->price,
            'status' => 'success'
        ]);

        // Subscriptions Table mein entry ki
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'payment_id' => $payment->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays($plan->duration_days),
            'status' => 'active'
        ]);

        // Tickets Table mein unique code save kiya
        $ticket = Ticket::create([
            'user_id' => $user->id,
            'payment_id' => $payment->id,
            'plan_id' => $plan->id,
            'ticket_code' => 'TCK-' . strtoupper(Str::random(6)),
            'status' => 'active'
        ]);

        //  Users Table ko update kiya
        $user->update([
            'status' => 'active',
            'plan_expiry' => $subscription->ends_at,
            'device_limit' => $plan->device_limit,
        ]);

        // redirect to ticket 
        return view('user.ticket', compact('payment', 'ticket', 'subscription'));
    }
}