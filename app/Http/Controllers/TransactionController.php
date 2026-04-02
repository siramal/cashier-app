<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Transaction::with('user');
            
            if ($request->has('start_date') && $request->start_date) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }
            
            if ($request->has('end_date') && $request->end_date) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }
            
            $transactions = $query->latest()->paginate(10);
            
            return view('transactions.index', compact('transactions'));
        } catch (\Exception $e) {
            Log::error('Error in TransactionController@index: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function create()
    {
        try {
            $products = Product::with('category')->where('stock', '>', 0)->get();
            return view('transactions.create', compact('products'));
        } catch (\Exception $e) {
            Log::error('Error in TransactionController@create: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function store(Request $request)
    {
        try {
            // Log request data
            Log::info('Transaction store request received', [
                'cart' => $request->cart,
                'paid_amount' => $request->paid_amount,
                'notes' => $request->notes
            ]);
            
            // Validate request
            $validated = $request->validate([
                'cart' => 'required|string',
                'paid_amount' => 'required|numeric|min:0',
                'notes' => 'nullable|string'
            ]);
            
            Log::info('Validation passed');
            
            // Decode cart
            $cart = json_decode($request->cart, true);
            if (!$cart || !is_array($cart)) {
                Log::error('Invalid cart data', ['cart' => $request->cart]);
                return response()->json([
                    'success' => false,
                    'message' => 'Data keranjang tidak valid'
                ], 422);
            }
            
            Log::info('Cart decoded', ['cart_items' => count($cart)]);
            
            DB::beginTransaction();
            
            $subtotal = 0;
            $cartItems = [];
            
            // Process each cart item
            foreach ($cart as $item) {
                if (!isset($item['product_id']) || !isset($item['quantity'])) {
                    throw new \Exception('Item keranjang tidak lengkap');
                }
                
                $product = Product::find($item['product_id']);
                if (!$product) {
                    throw new \Exception('Produk dengan ID ' . $item['product_id'] . ' tidak ditemukan');
                }
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception('Stok produk ' . $product->name . ' tidak mencukupi. Stok tersedia: ' . $product->stock);
                }
                
                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;
                
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal
                ];
            }
            
            $tax = $subtotal * 0.1;
            $total = $subtotal + $tax;
            
            Log::info('Transaction calculation', [
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $request->paid_amount
            ]);
            
            if ($request->paid_amount < $total) {
                throw new \Exception('Jumlah bayar kurang dari total. Total: ' . $total . ', Bayar: ' . $request->paid_amount);
            }
            
            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => 0,
                'total' => $total,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->paid_amount - $total,
                'payment_method' => 'cash',
                'notes' => $request->notes
            ]);
            
            Log::info('Transaction created', ['transaction_id' => $transaction->id]);
            
            // Create transaction details and update stock
            foreach ($cartItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                    'subtotal' => $item['subtotal']
                ]);
                
                $item['product']->decrement('stock', $item['quantity']);
                
                Log::info('Product stock updated', [
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'new_stock' => $item['product']->fresh()->stock
                ]);
            }
            
            DB::commit();
            
            Log::info('Transaction completed successfully', ['transaction_id' => $transaction->id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
                'transaction' => $transaction
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation error in transaction store', [
                'errors' => $e->errors(),
                'request' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid: ' . json_encode($e->errors())
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in TransactionController@store: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show(Transaction $transaction)
    {
        try {
            $transaction->load('user', 'details.product');
            return view('transactions.show', compact('transaction'));
        } catch (\Exception $e) {
            Log::error('Error in TransactionController@show: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function print(Transaction $transaction)
    {
        try {
            $transaction->load('user', 'details.product');
            return view('transactions.print', compact('transaction'));
        } catch (\Exception $e) {
            Log::error('Error in TransactionController@print: ' . $e->getMessage());
            return back()->with('error', 'Gagal mencetak transaksi: ' . $e->getMessage());
        }
    }
}