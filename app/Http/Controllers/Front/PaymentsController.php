<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Stripe\Stripe;

class PaymentsController extends Controller
{
    public function create(Order $order)
    {
        return view('front.payments.create', [
            'order' => $order,
        ]);
    }
    public function createStripePaymentIntent(Order $order)
    {

        $amountInCents = $order->items->sum(fn($item) => $item->price * $item->quantity) * 100;

        $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));

        $paymentIntent = $stripe->paymentIntents->create([
            'amount' => $amountInCents,
            'currency' => 'usd',
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return [
            'clientSecret' => $paymentIntent->client_secret,
        ];
    }


    public function confirm(Request $request, Order $order)
    {

        $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
        $paymentIntent = $stripe->paymentIntents->retrieve(
            $request->query('payment_intent'),
            []
        );
       
        if ($paymentIntent->status == 'succeeded') {
            try {
         // Create Payment
         $payment = new Payment();
         $payment->forceFill([
            'order_id' => $order->id,
            'amount' => $paymentIntent->amount,
            'currency' => $paymentIntent->currency,
            'method' => 'stripe',
            'status' => 'completed',
            'transaction_id' => $paymentIntent->id,
            'transaction_data' => json_encode($paymentIntent),

         ])->save();
            } catch (QueryException $e) {
                echo $e->getMessage();
                return;
            }

         event('payment.created', $payment->id);

         return redirect()->route('home', [
            'status' => 'payment-succeeded'
         ]);
        }

      //dd($paymentIntent);
       
    }
}
