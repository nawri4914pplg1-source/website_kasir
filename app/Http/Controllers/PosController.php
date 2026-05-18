<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        $categories = Category::all();
        return view('kasir.pos.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'pay_amount' => 'required|numeric',
            'payment_method' => 'required|in:cash,qris,transfer',
        ]);

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                $totalPrice += $product->price * $item['qty'];
            }

            $discount = $request->discount ?? 0;
            $tax = $totalPrice * 0.1; // 10% tax example
            $finalTotal = $totalPrice - $discount + $tax;

            if ($request->payment_method === 'cash' && $request->pay_amount < $finalTotal) {
                return response()->json(['message' => 'Uang bayar tidak cukup'], 422);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'total_price' => $finalTotal,
                'pay_amount' => $request->pay_amount,
                'change_amount' => max(0, $request->pay_amount - $finalTotal),
                'discount' => $discount,
                'tax' => $tax,
                'payment_method' => $request->payment_method,
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['qty'],
                ]);

                // Update stock
                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'sale_id' => $sale->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function showReceipt(Sale $sale)
    {
        $sale->load('details.product', 'user');
        return view('kasir.pos.receipt', compact('sale'));
    }
}
