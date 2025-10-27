<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->get()
            ->groupBy('category.name');

        return view('cashier.index', compact('products'));
    }

    public function processTransaction(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'table_number' => 'nullable|string|max:50',
            'payment_method' => 'required|in:cash,debit,credit,qris,transfer',
            'payment_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $transactionItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return redirect()->back()->withErrors(['Stok tidak cukup untuk produk: ' . $product->name]);
                }

                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $transactionItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ];

                // Kurangi stok produk
                $product->decrement('stock', $item['quantity']);
            }

            // hitung pajak ambil pajak dari input atau set 0
            $tax = $request->input('tax', 0);
            $total = $subtotal + $tax;

            //Validasi pembayaran
            if ($validated['payment_amount'] < $total) {
                return redirect()->back()->withErrors(['Jumlah pembayaran tidak mencukupi.']);
            }

            $change = $validated['payment_amount'] - $total;

            // Simpan transaksi
            $transaction = Transaction::create([
                'user_id' => Auth::user()->id,
                'table_number' => $validated['table_number'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_amount' => $validated['payment_amount'],
                'change_amount' => $change,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($transactionItems as &$item) {
                $transaction->transactionItems()->create($item);
            }

            DB::commit();

            return redirect()->route('cashier.index')->with('success', 'Transaksi berhasil diproses.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->withErrors(['Terjadi kesalahan saat memproses transaksi.']);
        }
    }
    public function showTransaction(Transaction $transaction)
    {
        $transaction->load('transactionItems', 'user');
        return view('cashier.transaction_detail', compact('transaction'));
    }
}
