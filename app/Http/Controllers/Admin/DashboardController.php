<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin summary dashboard.
     */
    public function index(): View
    {
        $today = today();
        $revenueToday = (float) Transaction::whereDate('created_at', $today)->sum('total_amount');
        $revenueMonth = (float) Transaction::whereYear('created_at', $today->year)
            ->whereMonth('created_at', $today->month)
            ->sum('total_amount');
        $transactionsToday = Transaction::whereDate('created_at', $today)->count();
        $profitToday = (float) TransactionDetail::query()
            ->whereHas('transaction', fn ($query) => $query->whereDate('created_at', $today))
            ->selectRaw('COALESCE(SUM((price_at_sale - buy_price_at_sale) * qty), 0) as profit')
            ->value('profit');

        $topProducts = TransactionDetail::query()
            ->select('product_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->with('product:id,product_code,name')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->orderBy('stock')
            ->limit(10)
            ->get();

        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'revenueToday',
            'revenueMonth',
            'transactionsToday',
            'profitToday',
            'topProducts',
            'lowStockProducts',
            'recentTransactions',
        ));
    }
}
