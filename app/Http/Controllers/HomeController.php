<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ gunakan ini, bukan App\Http\Controllers\Auth
use App\Models\FinancialRecord;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class HomeController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ringkasan saldo
        $totalIncome  = FinancialRecord::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $totalExpense = FinancialRecord::where('user_id', $userId)->where('type', 'expense')->sum('amount');
        $balance      = $totalIncome - $totalExpense;

        // Statistik per bulan (6 bulan terakhir)
        $months = [];
        $incomeSeries = [];
        $expenseSeries = [];

        $period = CarbonPeriod::create(Carbon::now()->subMonths(5)->startOfMonth(), '1 month', Carbon::now());
        foreach ($period as $month) {
            $label = $month->format('Y-m');

            $income = FinancialRecord::where('user_id', $userId)
                ->where('type', 'income')
                ->whereYear('transacted_at', $month->year)
                ->whereMonth('transacted_at', $month->month)
                ->sum('amount');

            $expense = FinancialRecord::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereYear('transacted_at', $month->year)
                ->whereMonth('transacted_at', $month->month)
                ->sum('amount');

            $months[] = $label;
            $incomeSeries[] = (float) $income;
            $expenseSeries[] = (float) $expense;
        }

        // Transaksi terbaru
        $recentRecords = FinancialRecord::where('user_id', $userId)
            ->orderByDesc('transacted_at')
            ->limit(5)
            ->get();

        return view('pages.app.home', [
            'balance'       => $balance,
            'totalIncome'   => $totalIncome,
            'totalExpense'  => $totalExpense,
            'months'        => $months,
            'incomeSeries'  => $incomeSeries,
            'expenseSeries' => $expenseSeries,
            'recentRecords' => $recentRecords,
        ]);
    }
}
