<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    // Mostra carrello
    public function index()
    {
        $sessionId = session()->getId();
        $cartItems = CartItem::where('session_id', $sessionId)
                            ->with('product')
                            ->get();
        
        $viewData = [];
        $viewData['title'] = 'Carrello - Climbing Store';
        $viewData['cartItems'] = $cartItems;
        $viewData['total'] = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });
        
        return view('cart.index', compact('viewData'));
    }

    // Aggiungi al carrello
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $sessionId = session()->getId();

        // Verifica se il prodotto è già nel carrello
        $cartItem = CartItem::where('session_id', $sessionId)
                           ->where('product_id', $productId)
                           ->first();

        if ($cartItem) {
            // Aumenta quantità
            $cartItem->quantity += $request->input('quantity', 1);
            $cartItem->save();
        } else {
            // Crea nuovo item
            CartItem::create([
                'session_id' => $sessionId,
                'product_id' => $productId,
                'quantity' => $request->input('quantity', 1),
                'price' => $product->price
            ]);
        }

        return redirect()->route('cart.index')
                        ->with('success', 'Prodotto aggiunto al carrello!');
    }

    // Aggiorna quantità
    public function update(Request $request, $itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        
        if ($request->quantity > 0) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        } else {
            $cartItem->delete();
        }

        return redirect()->route('cart.index')
                        ->with('success', 'Carrello aggiornato!');
    }

    // Rimuovi dal carrello
    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cartItem->delete();

        return redirect()->route('cart.index')
                        ->with('success', 'Prodotto rimosso dal carrello!');
    }

    // Svuota carrello
    public function clear()
    {
        $sessionId = session()->getId();
        CartItem::where('session_id', $sessionId)->delete();

        return redirect()->route('cart.index')
                        ->with('success', 'Carrello svuotato!');
    }

    // Conta items nel carrello (per badge navbar)
    public static function getCartCount()
    {
        $sessionId = session()->getId();
        return CartItem::where('session_id', $sessionId)
                      ->sum('quantity');
    }
}