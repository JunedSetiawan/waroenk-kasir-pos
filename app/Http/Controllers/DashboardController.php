<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Hari Ini
        $today = Carbon::today();
        $todayStats = [
            'total_transactions' => Transaction::whereDate('created_at', $today)->count(),
            'total_revenue' => Transaction::whereDate('created_at', $today)->sum('total'),
            'total_items_sold' => DB::table('transaction_items')
                ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
                ->whereDate('transactions.created_at', $today)
                ->sum('transaction_items.quantity'),
            'average_transaction' => Transaction::whereDate('created_at', $today)->avg('total') ?? 0,
        ];

        // Statistik Bulan Ini
        $thisMonth = Carbon::now()->startOfMonth();
        $monthStats = [
            'total_transactions' => Transaction::where('created_at', '>=', $thisMonth)->count(),
            'total_revenue' => Transaction::where('created_at', '>=', $thisMonth)->sum('total'),
        ];

        // Pendapatan 7 Hari Terakhir (untuk chart)
        $last7Days = Transaction::where('created_at', '>=', Carbon::now()->subDays(7))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Produk Terlaris (Top 5)
        $topProducts = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(transaction_items.quantity) as total_sold'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->whereDate('transaction_items.created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Metode Pembayaran (Hari Ini)
        $paymentMethods = Transaction::whereDate('created_at', $today)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('payment_method')
            ->get();

        // Transaksi Terbaru
        $recentTransactions = Transaction::with(['user', 'transactionItems'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Produk Stok Rendah
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->where('is_active', true)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Statistik Tambahan
        $totalProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::count();

        return view('dashboard.index', compact(
            'todayStats',
            'monthStats',
            'last7Days',
            'topProducts',
            'paymentMethods',
            'recentTransactions',
            'lowStockProducts',
            'totalProducts',
            'totalCategories'
        ));
    }
}
