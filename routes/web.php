<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Home redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products (Admin only)
    Route::resource('products', ProductController::class)->middleware('role:admin');
    
    // Categories (Admin only)
    Route::resource('categories', CategoryController::class)->middleware('role:admin');
    
    // Transactions
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
    
    // Reports (Admin only)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    
    // API endpoints
    Route::get('/api/products', [ProductController::class, 'apiProducts'])->name('api.products');
    
    // API Sales Data for Chart
    Route::get('/api/sales-data', function (Request $request) {
        try {
            $period = $request->get('period', '7days');
            
            if ($period == '7days') {
                $data = DB::table('transactions')
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
                    ->where('created_at', '>=', now()->subDays(7))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
            } else {
                $data = DB::table('transactions')
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as total'))
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
            }
            
            return response()->json([
                'labels' => $data->pluck('date'),
                'values' => $data->pluck('total')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch sales data',
                'message' => $e->getMessage()
            ], 500);
        }
    })->name('api.sales-data');
});