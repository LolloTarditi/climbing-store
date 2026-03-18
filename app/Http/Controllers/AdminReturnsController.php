<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReturnRequest;
use App\Models\Product;

class AdminReturnsController extends Controller
{
    public function index()
    {
        $returns = ReturnRequest::with(['order', 'user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'pending' => ReturnRequest::where('status', 'pending')->count(),
            'approved' => ReturnRequest::where('status', 'approved')->count(),
            'rejected' => ReturnRequest::where('status', 'rejected')->count(),
            'completed' => ReturnRequest::where('status', 'completed')->count(),
        ];

        return view('admin.returns.index', [
            'returns' => $returns,
            'stats' => $stats
        ]);
    }

    public function show($id)
    {
        $return = ReturnRequest::with(['order.items.product', 'user', 'items.product'])
            ->findOrFail($id);

        return view('admin.returns.show', [
            'return' => $return
        ]);
    }

    public function approve(Request $request, $id)
    {
        $return = ReturnRequest::findOrFail($id);

        $return->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->route('admin.returns.show', $id)
            ->with('success', 'Reso approvato con successo!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|min:10'
        ]);

        $return = ReturnRequest::findOrFail($id);

        $return->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->route('admin.returns.show', $id)
            ->with('success', 'Reso rifiutato.');
    }

    public function complete($id)
    {
        $return = ReturnRequest::with('items')->findOrFail($id);

        if ($return->status !== 'approved') {
            return back()->with('error', 'Puoi completare solo i resi approvati!');
        }

        foreach ($return->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increment('qta', $item->quantity);
            }
        }

        $return->update([
            'status' => 'completed'
        ]);

        return redirect()->route('admin.returns.show', $id)
            ->with('success', 'Reso completato! Stock prodotti ripristinato.');
    }
}