<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class CheckoutController extends Controller
{
    public function index()
    {
        $sessionId = session()->getId();

        $cartItems = CartItem::where('session_id', $sessionId)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Il carrello è vuoto!');
        }

        $viewData = [];
        $viewData['title'] = 'Checkout - Climbing Store';
        $viewData['cartItems'] = $cartItems;
        $viewData['total'] = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return view('checkout.index', compact('viewData'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string',
            'city' => 'required|string',
            'zip' => 'required|string',
            'payment_method' => 'required|in:card,paypal,bank'
        ]);

        $sessionId = session()->getId();

        $cartItems = CartItem::where('session_id', $sessionId)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Il carrello è vuoto!');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $customer = Customer::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
                'zip' => $request->zip
            ]
        );

        // Se NON è carta, mantieni la tua simulazione attuale
        if ($request->payment_method !== 'card') {
            $order = Order::create([
                'customer_id' => $customer->id,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'status' => 'completed'
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price
                ]);
            }

            CartItem::where('session_id', $sessionId)->delete();
            session(['last_order_id' => $order->id]);

            return redirect()->route('checkout.success')
                ->with('success', 'Ordine completato con successo!');
        }

        // Stripe solo per pagamento con carta
        $order = Order::create([
            'customer_id' => $customer->id,
            'total' => $total,
            'payment_method' => 'card',
            'status' => 'pending'
        ]);

        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->price
            ]);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];

        foreach ($cartItems as $cartItem) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $cartItem->product->name,
                    ],
                    'unit_amount' => (int) round($cartItem->price * 100),
                ],
                'quantity' => $cartItem->quantity,
            ];
        }

        $checkoutSession = StripeSession::create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'customer_email' => $customer->email,
            'line_items' => $lineItems,
            'metadata' => [
                'order_id' => $order->id,
            ],
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        $order->update([
            'stripe_session_id' => $checkoutSession->id,
        ]);

        return redirect($checkoutSession->url);
    }

    public function success(Request $request)
    {
        $viewData = [];
        $viewData['title'] = 'Ordine Completato!';

        $stripeSessionId = $request->query('session_id');

        if ($stripeSessionId) {
            Stripe::setApiKey(config('services.stripe.secret'));

            $stripeSession = StripeSession::retrieve($stripeSessionId);

            $order = Order::where('stripe_session_id', $stripeSessionId)
                ->with('items.product')
                ->first();

            if ($order && $stripeSession->payment_status === 'paid') {
                $order->update([
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $stripeSession->payment_intent ?? null,
                ]);

                CartItem::where('session_id', session()->getId())->delete();
                session(['last_order_id' => $order->id]);
                $viewData['order'] = $order->fresh('items.product');
            } elseif ($order) {
                $viewData['order'] = $order;
            }
        } else {
            $orderId = session('last_order_id');

            if ($orderId) {
                $viewData['order'] = Order::with('items.product')->find($orderId);
            }
        }

        return view('checkout.success', compact('viewData'));
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')
            ->with('error', 'Pagamento annullato. Nessun addebito effettuato.');
    }
}