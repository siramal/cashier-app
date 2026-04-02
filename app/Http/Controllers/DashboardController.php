<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $today = date('Y-m-d');
        
        // Stats for today
        $totalSalesToday = Transaction::whereDate('created_at', $today)->sum('total');
        $totalTransactions = Transaction::whereDate('created_at', $today)->count();
        $productsSold = Transaction::whereDate('created_at', $today)
            ->with('details')
            ->get()
            ->sum(function ($transaction) {
                return $transaction->details->sum('quantity');
            });
        
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        // Chart data for last 7 days
        $chartData = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();
        
        // Top 5 products
        $topProducts = TransactionDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_quantity')
        )
        ->with('product')
        ->groupBy('product_id')
        ->orderBy('total_quantity', 'desc')
        ->limit(5)
        ->get();
        
        $topProductsData = [
            'labels' => $topProducts->pluck('product.name')->toArray(),
            'values' => $topProducts->pluck('total_quantity')->toArray()
        ];
        
        // Sales by category for last 30 days
        $categorySales = TransactionDetail::select(
            'categories.name as category_name',
            DB::raw('SUM(transaction_details.subtotal) as total_sales')
        )
        ->join('products', 'transaction_details.product_id', '=', 'products.id')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->where('transaction_details.created_at', '>=', now()->subDays(30))
        ->groupBy('categories.id', 'categories.name')
        ->orderBy('total_sales', 'desc')
        ->limit(6)
        ->get();
        
        $categorySalesData = [
            'labels' => $categorySales->pluck('category_name')->toArray(),
            'values' => $categorySales->pluck('total_sales')->toArray()
        ];
        
        return view('dashboard', compact(
            'totalSalesToday', 
            'totalTransactions', 
            'productsSold',
            'recentTransactions', 
            'chartData',
            'topProductsData',
            'categorySalesData'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
