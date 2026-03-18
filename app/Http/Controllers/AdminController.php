<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class AdminController extends Controller
{
    // Mostra lista prodotti
    
    public function index()
    {
        $viewData = [];
        $viewData['title'] = 'Admin Panel - Home';
        
        return view('admin.home', compact('viewData'));
    }
    
    public function productList()
    {
        $viewData = [];
        $viewData['title'] = 'Admin - Products';
        $viewData['subtitle'] = 'Lista dei prodotti';
        $viewData['products'] = Product::all();
        
        return view('admin.products.index', compact('viewData'));
    }

    // Mostra form per creare nuovo prodotto
    public function create()
    {
        $viewData = [];
        $viewData['title'] = 'Crea Prodotto';
        
        return view('admin.products.create', compact('viewData'));
    }

    // Salva nuovo prodotto
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'img' => 'nullable|img|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->img = null;
        $product->qta = 0; 

        // Gestione immagine (opzionale)
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/products'), $imageName);
            $product->img = $imageName;
        }

        $product->save();

        return redirect()->route('MyAdminProducts')->with('success', 'Prodotto creato con successo!');
    }

    // Mostra form per modificare prodotto
    public function edit($id)
    {
        $viewData = [];
        $viewData['title'] = 'Modifica Prodotto';
        $viewData['product'] = Product::findOrFail($id);
        
        return view('admin.products.edit', compact('viewData'));
    }

    // Aggiorna prodotto
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'img' => 'nullable|img|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        
        // Gestione immagine (opzionale)
        if ($request->hasFile('img')) {
            // Elimina vecchia immagine se esiste
            if ($product->img && file_exists(public_path('imgs/products/'.$product->img))) {
                unlink(public_path('imgs/products/'.$product->img));
            }
            
            $imgName = time().'.'.$request->img->extension();
            $request->img->move(public_path('imgs/products'), $imgName);
            $product->img = $imgName;
        }
        
        $product->save();

        return redirect()->route('MyAdminProducts')->with('success', 'Prodotto aggiornato con successo!');
    }

    // Elimina prodotto
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Elimina immagine se esiste
        if ($product->img && file_exists(public_path('imgs/products/'.$product->img))) {
            unlink(public_path('imgs/products/'.$product->img));
        }
        
        $product->delete();

        return redirect()->route('MyAdminProducts')->with('success', 'Prodotto eliminato con successo!');
    }
}