<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $viewData = [];
        $viewData['title'] = 'Statistiche - Climbing Store';
        
        // Statistiche generali
        $viewData['totalOrders'] = Order::count();
        $viewData['totalRevenue'] = Order::sum('total');
        $viewData['totalCustomers'] = Customer::count();
        $viewData['avgOrderValue'] = Order::avg('total');
        
        // Ordini per mese (ultimi 6 mesi)
        $viewData['monthlyOrders'] = Order::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total) as revenue')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->get();
        
        // Top 5 prodotti più venduti
        $viewData['topProducts'] = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        // Ultimi 10 ordini
        $viewData['recentOrders'] = Order::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Metodi di pagamento
        $viewData['paymentMethods'] = Order::select('payment_method', DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get();
        
        return view('admin.stats.index', compact('viewData'));
    }
}