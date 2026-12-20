<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        // Ambil semua kategori dengan produk aktif
        $categories = Category::with(['products' => function ($query) {
            $query->where('is_active', true)->where('stock', '>', 0);
        }])->get();

        // Ambil semua produk untuk filter
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->get();

        return view('home', compact('categories', 'products'));
    }

    public function processTransaction(Request $request)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Silakan login terlebih dahulu untuk melakukan transaksi.');
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'table_number' => 'nullable|string|max:50',
            'payment_method' => 'required|in:tunai,debit,kredit,qris,transfer',
            'payment_amount' => 'required|numeric|min:0',
            'tax_type' => 'required|in:percent,rupiah',
            'tax' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $transactionItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Stok tidak cukup untuk produk: ' . $product->name)->withInput();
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

            // hitung pajak
            $tax = 0;
            if ($validated['tax_type'] === 'percent' && isset($validated['tax_percent'])) {
                // Hitung pajak berdasarkan persen dari subtotal
                $tax = round($subtotal * ($validated['tax_percent'] / 100), 2);
            } elseif ($validated['tax_type'] === 'rupiah' && isset($validated['tax'])) {
                // Pajak langsung dalam rupiah
                $tax = $validated['tax'];
            }

            $total = $subtotal + $tax;

            //Validasi pembayaran
            if ($validated['payment_amount'] < $total) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Jumlah pembayaran tidak mencukupi.')->withInput();
            }

            $change = $validated['payment_amount'] - $total;

            // Simpan transaksi
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'table_number' => $validated['table_number'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_amount' => $validated['payment_amount'],
                'change_amount' => $change,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($transactionItems as $item) {
                $transaction->transactionItems()->create($item);
            }

            DB::commit();

            // Redirect kembali ke halaman kasir dengan success dan transaction id
            return redirect()->route('home')->with([
                'success' => 'Transaksi berhasil! Total: ' . formatRupiah($total) . ', Kembalian: ' . formatRupiah($change),
                'transaction_id' => $transaction->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses transaksi: ' . $e->getMessage())->withInput();
        }
    }

    public function getReceipt($id)
    {
        $transaction = Transaction::with(['transactionItems', 'user'])->findOrFail($id);

        // Ambil setting items untuk header nota
        $settingItems = \App\Models\SettingItem::pluck('value', 'key')->toArray();

        return response()->json([
            'transaction' => $transaction,
            'settingItems' => $settingItems
        ]);
    }

    public function getRecentTransactions()
    {
        // Ambil 5 transaksi terakhir untuk user yang sedang login
        $transactions = Transaction::with(['transactionItems'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json($transactions);
    }
}
