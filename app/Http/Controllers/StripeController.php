<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Balance;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class StripeController extends Controller
{
    public function create(Request $request){
        Stripe::setApiKey(env('STRIPE_SK'));

        $products = [
            ['name' => 'Test Product 1', 'price' => 100, 'quantity' => 1],
            ['name' => 'Test Product 2', 'price' => 200, 'quantity' => 2],
            ['name' => 'Test Product 3', 'price' => 150, 'quantity' => 1],
        ];
        $lineItems = [];
        foreach ($products as $product) {
            $lineItems[] =[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $product['name'],
                    ],
                    'unit_amount' => $product['price'],
                ],
                'quantity' => $product['quantity'],
            ];
        }

        $paymentIntent = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url'=> route('stripe.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'=> route('stripe.cancel').'?session_id={CHECKOUT_SESSION_ID}',
            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => Str::random(10),
                    'user_id' => rand(100,999),
                ],
//                'application_fee_amount' => 9 * 100,
            ]
        ]);

        return redirect()->away($paymentIntent->url);
    }

    public function stripeSuccess(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SK'));

        $sessionId = $request->get('session_id');

        $session = Session::retrieve($sessionId);
        $paymentIntent = PaymentIntent::retrieve($session->payment_intent);

        if ($paymentIntent->status == 'succeeded') {
            return [
                $paymentIntent->status,
                $paymentIntent->amount,
                $paymentIntent->currency,
                $paymentIntent->application_fee_amount,
                $paymentIntent->metadata['order_id'],
                $paymentIntent->metadata['user_id'],
            ];
        }
    }

    public function stripeCancel(){
        return 'Stripe cancel';
    }

    public function connectAccount(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SK'));

        $account = Account::create([
            'type' => 'express',
            'email' => 'rubayetislam16@gmail.com',
            'country' => 'us',
//            'capabilities' => [
//                'card_payments' => ['requested' => true],
//                'transfers'     => ['requested' => true],
//            ],
            'settings'     => [
                'payouts' => [
                    'schedule' => [
                        'interval' => 'manual',
                    ],
                ],
            ],
        ]);

        $onBoard = AccountLink::create([
            'account' => $account->id,
            'refresh_url' => route('connect.stripe.refresh','session_id=' . $account->id),
            'return_url' => route('connect.stripe','session_id=' . $account->id),
            'type' => 'account_onboarding',
        ]);

//        dd($onBoard->url);

        return redirect()->away($onBoard->url);
    }

    public function refreshURL(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SK'));
        $sessionId = $request->get('session_id');

        $onBoard = AccountLink::create([
            'account' => $sessionId,
            'refresh_url' => route('connect.stripe.refresh','session_id=' . $sessionId),
            'return_url' => route('connect.stripe','session_id=' . $sessionId),
            'type' => 'account_onboarding',
        ]);

        return redirect()->away($onBoard->url);
    }

    public function returnAccount(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SK'));
//        dd($request->get('session_id'));
        $account = Account::retrieve($request->get('session_id'));

//        dd($account);
//        dd([
//            'charges_enabled' => $account->charges_enabled,
//            'payouts_enabled' => $account->payouts_enabled,
//            'requirements' => $account->requirements,
//        ]);

//        dd([
//            'capabilities' => $account->capabilities,
//            'requirements' => $account->requirements,
//        ]);

//        if ($account->charges_enabled && $account->payouts_enabled){
            $products = [
                ['name' => 'Test Product 1', 'price' => 1000, 'quantity' => 1],
                ['name' => 'Test Product 2', 'price' => 2000, 'quantity' => 2],
                ['name' => 'Test Product 3', 'price' => 1500, 'quantity' => 1],
            ];
            $lineItems = [];
            foreach ($products as $product) {
                $lineItems[] =[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $product['name'],
                        ],
                        'unit_amount' => $product['price'],
                    ],
                    'quantity' => $product['quantity'],
                ];
            }

            $paymentIntent = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url'=> route('stripe.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'=> route('stripe.cancel').'?session_id={CHECKOUT_SESSION_ID}',
                'payment_intent_data' => [
                    'transfer_data' => [
                        'destination' => $account->id,
                    ],
                    'application_fee_amount' => 9 * 100,
                    'metadata' => [
                        'order_id' => Str::random(10),
                    ]
                ]
            ]);

//            dd($paymentIntent);

            return redirect()->away($paymentIntent->url);
//        }
//
//        return 'failed';

    }

    public function stripePaymentIntent(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SK'));
        $paymentIntent = PaymentIntent::all();
        $balance = Balance::retrieve();
        $availableAmount = 0;
        foreach ($balance->available as $fund) {
            $availableAmount += $fund->amount / 100; // convert cents to dollars
        }

        // Get pending balance
        $pendingAmount = 0;
        foreach ($balance->pending as $fund) {
            $pendingAmount += $fund->amount / 100;
        }
        dd($availableAmount,$pendingAmount);
        foreach ($paymentIntent->data as $paymentIntents) {
            echo "ID: {$paymentIntents->id}, Amount: {$paymentIntents->amount}, Status: {$paymentIntents->status} \n";
        }
    }
}
