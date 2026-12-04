<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    /**
     * Show the printable thermal receipt for a sale.
     */
    public function show(string $invoiceNumber): View
    {
        $transaction = Transaction::with(['details.product', 'user'])
            ->where('invoice_number', $invoiceNumber)
            ->firstOrFail();

        abort_unless($transaction->user_id === auth()->id(), 403);

        return view('pos.receipt', compact('transaction'));
    }
}
