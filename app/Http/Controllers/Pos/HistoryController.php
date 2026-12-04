<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Show the current cashier's transactions for today.
     */
    public function index(): View
    {
        $transactions = Transaction::withCount('details')
            ->where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        $totalSales = (float) $transactions->sum('total_amount');
        $totalCash = (float) $transactions->sum('pay_amount');
        $totalChange = (float) $transactions->sum('change_amount');

        return view('pos.history', compact(
            'transactions',
            'totalSales',
            'totalCash',
            'totalChange',
        ));
    }
}
