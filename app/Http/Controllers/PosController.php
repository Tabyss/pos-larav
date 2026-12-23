<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();$todayTransactions = Transaction::whereDate('created_at', today())->latest()->get();

        return view('pos.index', compact('products', 'todayTransactions'));
    }

    public function findByBarcode($barcode)
    {
        $product = Product::where('barcode',$barcode)->first();

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json($product);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'paid_amount' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $totalProfit = 0;
            $itemsData = [];

            foreach ($request->cart as$item) {
                $product = Product::findOrFail($item['id']);
                $qty = (int)$item['qty'];

                if ($product->stock <$qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi!");
                }

                $subtotal = $product->selling_price * $qty;
                $profit = ($product->selling_price - $product->purchase_price) *$qty;

                $totalAmount +=$subtotal;
                $totalProfit +=$profit;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->selling_price,
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stock',$qty);
            }

            if ($request->paid_amount <$totalAmount) {
                throw new \Exception("Uang bayar kurang!");
            }

            $transaction = Transaction::create([
                'invoice_code' => 'INV-' . date('YmdHis'),
                'total_amount' => $totalAmount,
                'total_profit' => $totalProfit,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->paid_amount -$totalAmount,
            ]);

            foreach ($itemsData as$data) {
                $transaction->items()->create($data);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil! Kembalian: Rp ' . number_format($transaction->change_amount, 0, ',', '.'), 'invoice' =>$transaction->invoice_code,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function receipt($invoice)
    {
        $transaction = Transaction::with('items.product')
            ->where('invoice_code', $invoice)
            ->firstOrFail();

        return view('pos.receipt', compact('transaction'));
    }
}
