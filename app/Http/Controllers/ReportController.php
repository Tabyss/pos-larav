<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $transactions = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest()
            ->get();

        $expenses = Expense::whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->latest('expense_date')
            ->get();

        $totalRevenue = $transactions->sum('total_amount');
        $grossProfit = $transactions->sum('total_profit');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $grossProfit - $totalExpenses;

        return view('reports.index', compact(
            'month',
            'year',
            'transactions',
            'expenses',
            'totalRevenue',
            'grossProfit',
            'totalExpenses',
            'netProfit'
        ));
    }

    public function storeExpense(Request $request)
    {
        $data = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|integer|min:0',
            'expense_date' => 'required|date',
        ]);

        Expense::create($data);

        return back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function exportCsv(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $transactions = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'asc')
            ->get();

        $expenses = Expense::whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->orderBy('expense_date', 'asc')
            ->get();

        $totalRevenue = $transactions->sum('total_amount');
        $grossProfit = $transactions->sum('total_profit');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $grossProfit - $totalExpenses;

        $fileName = "laporan-laba-rugi-{$year}-{$month}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($month, $year, $transactions, $expenses, $totalRevenue, $grossProfit, $totalExpenses, $netProfit) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Ringkasan Laporan
            fputcsv($handle, ["LAPORAN LABA RUGI BULAN {$month}/{$year}"]);
            fputcsv($handle, []);
            fputcsv($handle, ['Keterangan', 'Nominal (Rp)']);
            fputcsv($handle, ['Total Omzet', $totalRevenue]);
            fputcsv($handle, ['Laba Kotor (Margin)', $grossProfit]);
            fputcsv($handle, ['Total Pengeluaran Operasional', $totalExpenses]);
            fputcsv($handle, ['Laba Bersih', $netProfit]);
            fputcsv($handle, []);

            // Tabel Penjualan
            fputcsv($handle, ['RINCIAN TRANSAKSI PENJUALAN']);
            fputcsv($handle, ['No Invoice', 'Tanggal & Waktu', 'Total (Rp)', 'Laba Kotor (Rp)']);
            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $trx->invoice_code,
                    $trx->created_at->format('Y-m-d H:i'),
                    $trx->total_amount,
                    $trx->total_profit,
                ]);
            }
            fputcsv($handle, []);

            // Tabel Pengeluaran
            fputcsv($handle, ['RINCIAN PENGELUARAN OPERASIONAL']);
            fputcsv($handle, ['Tanggal', 'Keterangan', 'Nominal (Rp)']);
            foreach ($expenses as $exp) {
                fputcsv($handle, [
                    $exp->expense_date,
                    $exp->description,
                    $exp->amount,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroyExpense(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
