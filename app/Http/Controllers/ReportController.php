<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $period = $request->get('period', 'daily');
            $date = $request->get('date', date('Y-m-d'));
            $month = $request->get('month', date('Y-m'));

            $query = Transaction::with('user');

            if ($period == 'daily') {
                $query->whereDate('created_at', $date);
                $title = 'Laporan Harian - ' . date('d/m/Y', strtotime($date));
            } else {
                $query->whereYear('created_at', substr($month, 0, 4))
                    ->whereMonth('created_at', substr($month, 5, 2));
                $title = 'Laporan Bulanan - ' . date('F Y', strtotime($month . '-01'));
            }

            $transactions = $query->orderBy('created_at', 'desc')->get();

            $totalRevenue = $transactions->sum('total');
            $totalTransactions = $transactions->count();
            $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

            return view('reports.index', compact(
                'transactions',
                'totalRevenue',
                'totalTransactions',
                'averageTransaction',
                'period',
                'title'
            ));
        } catch (\Exception $e) {
            Log::error('Error in ReportController@index: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            // This is a placeholder for PDF export functionality
            // You can install barryvdh/laravel-dompdf for PDF export
            // composer require barryvdh/laravel-dompdf

            return redirect()->back()->with('info', 'Fitur export PDF akan segera tersedia.');
        } catch (\Exception $e) {
            Log::error('Error in ReportController@exportPdf: ' . $e->getMessage());
            return back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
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
