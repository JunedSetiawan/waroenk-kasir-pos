<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\SettingItem;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TransactionLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:transactions index')->only('index', 'show', 'export');
        $this->middleware('can:transactions void')->only('void');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Transaction::with(['user'])->select('transactions.*');

            // Apply filters
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('checkbox', function ($row) {
                    return view('components.table.checkbox', ['value' => $row->id])->render();
                })
                ->addColumn('invoice_number', function ($row) {
                    return '<span class="font-semibold text-brand-600">' . $row->transaction_code . '</span>';
                })
                ->addColumn('date', function ($row) {
                    return $row->created_at->format('d M Y H:i');
                })
                ->addColumn('cashier', function ($row) {
                    return $row->user ? $row->user->name : '-';
                })
                ->addColumn('table_number', function ($row) {
                    return $row->table_number ?: '-';
                })
                ->addColumn('payment_method', function ($row) {
                    $badges = [
                        'tunai' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Tunai</span>',
                        'debit' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">Debit</span>',
                        'kredit' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">Kredit</span>',
                        'qris' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">QRIS</span>',
                        'transfer' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">Transfer</span>',
                    ];
                    return $badges[$row->payment_method] ?? $row->payment_method;
                })
                ->addColumn('subtotal', function ($row) {
                    return formatRupiah($row->subtotal);
                })
                ->addColumn('tax', function ($row) {
                    return formatRupiah($row->tax);
                })
                ->addColumn('total', function ($row) {
                    return '<span class="font-semibold">' . formatRupiah($row->total) . '</span>';
                })
                ->addColumn('actions', function ($row) {
                    $showUrl = route('transactions.show', $row->id);
                    $permissionBase = 'transactions';

                    return view('components.table.actions', compact('showUrl', 'permissionBase'))->render();
                })
                ->orderColumn('date', function ($query, $order) {
                    $query->orderBy('created_at', $order);
                })
                ->orderColumn('cashier', function ($query, $order) {
                    $query->leftJoin('users', 'transactions.user_id', '=', 'users.id')
                        ->orderBy('users.name', $order)
                        ->select('transactions.*');
                })
                ->rawColumns(['checkbox', 'invoice_number', 'payment_method', 'total', 'actions'])
                ->make(true);
        }

        // Statistik hari ini
        $todayStats = [
            'total_transactions' => Transaction::whereDate('created_at', today())->count(),
            'total_revenue' => Transaction::whereDate('created_at', today())->sum('total'),
            'cash_payment' => Transaction::whereDate('created_at', today())
                ->where('payment_method', 'tunai')->sum('total'),
            'non_cash_payment' => Transaction::whereDate('created_at', today())
                ->whereIn('payment_method', ['debit', 'kredit', 'qris', 'transfer'])->sum('total'),
        ];

        return view('dashboard.pages.transactions.index', compact('todayStats'));
    }

    // Detail transaksi
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'transactionItems.product']);
        $settingItems = SettingItem::pluck('value', 'key')->toArray();

        return view('dashboard.pages.transactions.show', compact('transaction', 'settingItems'));
    }

    // Export laporan
    public function export(Request $request)
    {
        $query = Transaction::with(['user'])->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $transactions = $query->get();

        // Create CSV file
        $filename = 'transaksi_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
            'Pragma' => 'public',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');

            // BOM for UTF-8 Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header
            fputcsv($file, [
                'No',
                'Nomor Invoice',
                'Tanggal',
                'Kasir',
                'Nomor Meja',
                'Metode Pembayaran',
                'Subtotal',
                'Pajak',
                'Total'
            ]);

            // Data
            $no = 1;
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $no++,
                    $transaction->transaction_code,
                    $transaction->created_at->format('Y-m-d H:i:s'),
                    $transaction->user ? $transaction->user->name : '-',
                    $transaction->table_number ?: '-',
                    ucfirst($transaction->payment_method),
                    $transaction->subtotal,
                    $transaction->tax,
                    $transaction->total
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Void/Cancel transaksi (Super Admin only)
    public function void(Transaction $transaction)
    {
        DB::beginTransaction();
        try {
            // Kembalikan stok
            foreach ($transaction->transactionItems() as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            // Soft delete atau tambah status void
            $transaction->update(['status' => 'void']);

            DB::commit();
            return redirect()->back()->with('success', 'Transaksi berhasil dibatalkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membatalkan transaksi');
        }
    }
}
