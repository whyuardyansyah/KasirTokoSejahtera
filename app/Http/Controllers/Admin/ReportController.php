<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$start, $end, $userId] = $this->filters($request);

        $transactions = $this->baseQuery($start, $end, $userId)
            ->with(['user', 'details'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        [$omzet, $modal, $profit] = $this->totals($start, $end, $userId);

        $kasirs = User::where('role', 'kasir')->orderBy('name')->get(['id', 'name']);

        return view('admin.reports.index', [
            'transactions' => $transactions,
            'omzet' => $omzet,
            'modal' => $modal,
            'profit' => $profit,
            'kasirs' => $kasirs,
            'userId' => $userId,
            'startDate' => $start->format('Y-m-d'),
            'endDate' => $end->format('Y-m-d'),
        ]);
    }

    public function print(Request $request): View
    {
        [$start, $end, $userId] = $this->filters($request);

        $transactions = $this->baseQuery($start, $end, $userId)
            ->with(['user', 'details.product'])
            ->orderBy('created_at')
            ->get();

        [$omzet, $modal, $profit] = $this->totals($start, $end, $userId);

        $kasir = $userId ? User::find($userId) : null;

        return view('admin.reports.print', compact(
            'transactions',
            'omzet',
            'modal',
            'profit',
            'kasir',
            'start',
            'end',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        [$start, $end, $userId] = $this->filters($request);

        $transactions = $this->baseQuery($start, $end, $userId)
            ->with(['user', 'details.product'])
            ->orderBy('created_at')
            ->get();

        [$omzet, $modal, $profit] = $this->totals($start, $end, $userId);

        $filename = 'laporan-penjualan-'.$start->format('Ymd').'-'.$end->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($transactions, $omzet, $modal, $profit) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Invoice', 'Tanggal', 'Kasir', 'Kode Barang', 'Nama Barang',
                'Qty', 'Harga Jual', 'Harga Modal', 'Subtotal', 'Laba',
            ], ';');

            foreach ($transactions as $transaction) {
                foreach ($transaction->details as $detail) {
                    $profitLine = ((float) $detail->price_at_sale - (float) $detail->buy_price_at_sale) * $detail->qty;

                    fputcsv($handle, [
                        $transaction->invoice_number,
                        $transaction->created_at->format('d/m/Y H:i'),
                        $transaction->user?->name,
                        $detail->product?->product_code,
                        $detail->product?->name,
                        $detail->qty,
                        (float) $detail->price_at_sale,
                        (float) $detail->buy_price_at_sale,
                        (float) $detail->subtotal,
                        $profitLine,
                    ], ';');
                }
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['TOTAL OMZET', '', '', '', '', '', '', '', $omzet], ';');
            fputcsv($handle, ['TOTAL MODAL', '', '', '', '', '', '', '', $modal], ';');
            fputcsv($handle, ['LABA BERSIH', '', '', '', '', '', '', '', $profit], ';');

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Resolve the requested date range and cashier filter.
     *
     * @return array{0: Carbon, 1: Carbon, 2: int|string|null}
     */
    private function filters(Request $request): array
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfMonth();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfDay();

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [$start, $end, $request->input('user_id')];
    }

    private function baseQuery(Carbon $start, Carbon $end, int|string|null $userId): Builder
    {
        return Transaction::query()
            ->whereBetween('created_at', [$start, $end])
            ->when($userId, fn (Builder $query) => $query->where('user_id', $userId));
    }

    /**
     * @return array{0: float, 1: float, 2: float}
     */
    private function totals(Carbon $start, Carbon $end, int|string|null $userId): array
    {
        $omzet = (float) $this->baseQuery($start, $end, $userId)->sum('total_amount');

        $modal = (float) TransactionDetail::query()
            ->whereIn('transaction_id', $this->baseQuery($start, $end, $userId)->select('transactions.id'))
            ->selectRaw('COALESCE(SUM(buy_price_at_sale * qty), 0) as total')
            ->value('total');

        return [$omzet, $modal, $omzet - $modal];
    }
}
