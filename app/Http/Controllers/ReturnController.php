<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\ReturnItem;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function myOrders()
    {
        $user = Auth::user();

        $orders = Order::whereHas('customer', function ($query) use ($user) {
                $query->where('email', $user->email);
            })
            ->with(['items.product', 'returnRequests'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('returns.my-orders', [
            'orders' => $orders
        ]);
    }

    public function create($orderId)
    {
        $user = Auth::user();

        $order = Order::where('id', $orderId)
            ->whereHas('customer', function ($query) use ($user) {
                $query->where('email', $user->email);
            })
            ->with('items.product')
            ->firstOrFail();

        if (!method_exists($order, 'canRequestReturn') || !$order->canRequestReturn()) {
            return redirect()->route('returns.my-orders')
                ->with('error', 'Non puoi richiedere un reso per questo ordine.');
        }

        return view('returns.create', [
            'order' => $order
        ]);
    }

    public function store(Request $request, $orderId)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $user = Auth::user();

        $order = Order::where('id', $orderId)
            ->whereHas('customer', function ($query) use ($user) {
                $query->where('email', $user->email);
            })
            ->with('items')
            ->firstOrFail();

        if (!method_exists($order, 'canRequestReturn') || !$order->canRequestReturn()) {
            return back()->with('error', 'Non puoi richiedere un reso per questo ordine.');
        }

        $refundAmount = 0;
        foreach ($request->items as $item) {
            $orderItem = $order->items()->where('product_id', $item['product_id'])->first();
            if ($orderItem && $item['quantity'] <= $orderItem->quantity) {
                $refundAmount += $orderItem->price * $item['quantity'];
            }
        }

        $return = ReturnRequest::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'reason' => $request->reason,
            'refund_amount' => $refundAmount
        ]);

        foreach ($request->items as $item) {
            $orderItem = $order->items()->where('product_id', $item['product_id'])->first();
            if ($orderItem) {
                ReturnItem::create([
                    'return_id' => $return->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $orderItem->price
                ]);
            }
        }

        return redirect()->route('returns.my-orders')
            ->with('success', 'Richiesta di reso inviata con successo!');
    }

    public function show($id)
    {
        $return = ReturnRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['order.items.product', 'items.product'])
            ->firstOrFail();

        return view('returns.show', [
            'return' => $return
        ]);
    }
}