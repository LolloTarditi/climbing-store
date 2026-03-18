<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomersController extends Controller
{
    public function index()
    {
        $viewData = [];
        $viewData['title'] = 'Clienti - Climbing Store';
        $viewData['customers'] = Customer::withCount('orders')
                                        ->withSum('orders', 'total')
                                        ->orderBy('created_at', 'desc')
                                        ->get();
        
        return view('admin.customers.index', compact('viewData'));
    }

    public function show($id)
    {
        $viewData = [];
        $customer = Customer::with('orders.items.product')->findOrFail($id);
        
        $viewData['title'] = 'Cliente: ' . $customer->name;
        $viewData['customer'] = $customer;
        
        return view('admin.customers.show', compact('viewData'));
    }
}