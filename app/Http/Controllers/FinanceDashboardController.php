<?php

namespace App\Http\Controllers;

use App\Models\Curencey;
use App\Models\Restriction;
use App\Models\Tree1;
use App\Models\Tree2;
use App\Models\Tree3;
use App\Models\Tree4;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class FinanceDashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('لوحة المالية'), 403);

        $arabicMonths = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];

        $branchId = session('branch_id');
        $year = now()->year;
        $month = now()->month;
        $currencySymbol = Curencey::where('is_base', true)->first()?->symbol;

        $cashQuery = function () use ($branchId) {
            return Restriction::query()
                ->join('tree4s', 'restrictions.tree4_id', '=', 'tree4s.id')
                ->where('restrictions.branch_id', $branchId)
                ->whereIn('tree4s.tree3_code', [1202, 1203]);
        };

        $monthReceipts = $cashQuery()
            ->where('restrictions.type', 8)
            ->whereYear('restrictions.date', $year)
            ->whereMonth('restrictions.date', $month)
            ->sum('restrictions.madin');

        $monthPayments = $cashQuery()
            ->where('restrictions.type', 9)
            ->whereYear('restrictions.date', $year)
            ->whereMonth('restrictions.date', $month)
            ->sum('restrictions.dain');

        $cashTotals = $cashQuery()
            ->selectRaw('SUM(restrictions.madin) as total_madin, SUM(restrictions.dain) as total_dain')
            ->first();

        $cashBalance = ($cashTotals->total_madin ?? 0) - ($cashTotals->total_dain ?? 0);

        $cashBalancesByType = $cashQuery()
            ->selectRaw('tree4s.tree3_code, SUM(restrictions.madin) as total_madin, SUM(restrictions.dain) as total_dain')
            ->groupBy('tree4s.tree3_code')
            ->get()
            ->keyBy('tree3_code');

        $safeBalance = ($cashBalancesByType->get(1202)?->total_madin ?? 0) - ($cashBalancesByType->get(1202)?->total_dain ?? 0);
        $bankBalance = ($cashBalancesByType->get(1203)?->total_madin ?? 0) - ($cashBalancesByType->get(1203)?->total_dain ?? 0);

        $journalCount = Restriction::where('branch_id', $branchId)
            ->whereIn('type', [5, 6])
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->distinct()
            ->count('constant_number');

        $cashMonthly = $cashQuery()
            ->whereIn('restrictions.type', [8, 9])
            ->whereYear('restrictions.date', $year)
            ->selectRaw('MONTH(restrictions.date) as month, SUM(CASE WHEN restrictions.type = 8 THEN restrictions.madin ELSE 0 END) as receipts, SUM(CASE WHEN restrictions.type = 9 THEN restrictions.dain ELSE 0 END) as payments')
            ->groupByRaw('MONTH(restrictions.date)')
            ->orderByRaw('MONTH(restrictions.date)')
            ->get()
            ->keyBy('month');

        $months = [];
        $monthlyReceipts = [];
        $monthlyPayments = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = $arabicMonths[$i];
            $monthlyReceipts[] = $cashMonthly[$i]->receipts ?? 0;
            $monthlyPayments[] = $cashMonthly[$i]->payments ?? 0;
        }

        $cashFlowChart = new Chart();
        $cashFlowChart->labels($months);
        $cashFlowChart->dataset('المقبوضات', 'bar', $monthlyReceipts);
        $cashFlowChart->dataset('المدفوعات', 'bar', $monthlyPayments);
        $cashFlowChart->options([
            'responsive' => true,
            'maintainAspectRatio' => false,
        ]);

        $accountBalances = $cashQuery()
            ->selectRaw('tree4s.id, tree4s.tree4_name as name, SUM(restrictions.madin) - SUM(restrictions.dain) as balance')
            ->groupBy('tree4s.id', 'tree4s.tree4_name')
            ->orderBy('tree4s.tree4_name')
            ->get();

        $accountBalanceChart = new Chart();
        $accountBalanceChart
            ->labels($accountBalances->pluck('name')->all())
            ->dataset('الرصيد', 'bar', $accountBalances->pluck('balance')->all())
            ->options([
                'responsive' => true,
                'maintainAspectRatio' => false,
            ]);

        $treeCounts = [
            'tree1' => Tree1::count(),
            'tree2' => Tree2::count(),
            'tree3' => Tree3::count(),
            'tree4' => Tree4::count(),
        ];

        $treeSummary = Restriction::query()
            ->join('tree4s', 'restrictions.tree4_id', '=', 'tree4s.id')
            ->join('tree3s', 'tree4s.tree3_id', '=', 'tree3s.id')
            ->join('tree2s', 'tree3s.tree2_id', '=', 'tree2s.id')
            ->join('tree1s', 'tree2s.tree1_id', '=', 'tree1s.id')
            ->where('restrictions.branch_id', $branchId)
            ->selectRaw('tree2s.tree1_id, tree1s.tree1_code as code, tree1s.tree1_name as name, SUM(restrictions.madin) as total_debit, SUM(restrictions.dain) as total_credit')
            ->groupBy('tree2s.tree1_id', 'tree1s.tree1_code', 'tree1s.tree1_name')
            ->orderBy('tree1s.tree1_code')
            ->get();

        $totalDebit = $treeSummary->sum('total_debit');
        $totalCredit = $treeSummary->sum('total_credit');
        $balanceDifference = $totalDebit - $totalCredit;

        $typeLabels = [
            5 => 'قيد عام',
            6 => 'قيد مركب',
            8 => 'ايراد',
            9 => 'مصروف',
        ];

        $latestActivities = Restriction::where('branch_id', $branchId)
            ->whereIn('type', [5, 6, 8, 9])
            ->selectRaw('MAX(id) as id, constant_number, type, date, MAX(node) as node, SUM(madin) as amount')
            ->groupBy('constant_number', 'type', 'date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('dashboard.finance', compact(
            'currencySymbol',
            'monthReceipts',
            'monthPayments',
            'cashBalance',
            'safeBalance',
            'bankBalance',
            'journalCount',
            'cashFlowChart',
            'accountBalanceChart',
            'treeCounts',
            'treeSummary',
            'totalDebit',
            'totalCredit',
            'balanceDifference',
            'typeLabels',
            'latestActivities'
        ));
    }
}
