<?php

namespace App\Http\Controllers;

use App\Models\Curencey;
use App\Models\Restriction;
use App\Models\Tree2;
use App\Models\Tree3;
use App\Models\Tree4;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountingReportController extends Controller
{
    public function trialBalance()
    {
        $rows = Restriction::query()
            ->join('tree4s', 'tree4s.id', '=', 'restrictions.tree4_id')
            ->join('tree3s', 'tree3s.id', '=', 'tree4s.tree3_id')
            ->groupBy('tree3s.tree2_id')
            ->selectRaw('tree3s.tree2_id, SUM(restrictions.madin) AS total_madin, SUM(restrictions.dain) AS total_dain')
            ->get()
            ->keyBy('tree2_id');

        $items = Tree2::orderBy('tree2_code')->get()
            ->filter(fn($t) => $rows->has($t->id))
            ->map(function ($t) use ($rows) {
                $t->total_madin = (float) $rows[$t->id]->total_madin;
                $t->total_dain = (float) $rows[$t->id]->total_dain;
                $t->total_deferend = $t->total_madin - $t->total_dain;
                return $t;
            })
            ->filter(fn($t) => $t->total_madin > 0 || $t->total_dain > 0)
            ->values();

        $total_madin_amount = $items->sum('total_madin');
        $total_dain_amount = $items->sum('total_dain');
        $total_deferend_amount = $items->sum('total_deferend');

        return view('report.accounting.trial_balance', compact('items', 'total_madin_amount', 'total_dain_amount', 'total_deferend_amount'));
    }

    public function ledgerIndex(): View
    {
        $accounts = Tree4::with('tree3')->orderBy('tree4_code')->get();
        $groups = Tree3::orderBy('tree3_code')->get();
        $curenceies = Curencey::get();

        return view('report.accounting.ledger_index', compact('accounts', 'groups', 'curenceies'));
    }

    public function ledgerShow(Request $request): View|RedirectResponse
    {
        $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date'],
            'curencey_id' => ['required'],
        ]);

        $start = $request->start;
        $end = $request->end;
        $curencey = $this->currency($request->curencey_id);
        $branchId = session('branch_id');

        $tree4 = $request->filled('tree4_id')
            ? Tree4::with('tree3')->find($request->tree4_id)
            : null;
        $tree3 = ! $tree4 && $request->filled('tree3_id')
            ? Tree3::find($request->tree3_id)
            : null;

        if (! $tree4 && ! $tree3) {
            return redirect()->route('ledger.index')->with('error', 'يجب اختيار حساب أو مجموعة');
        }

        $accountsQuery = Tree4::with('tree3')->orderBy('tree4_code');

        if ($tree4) {
            $accountsQuery->whereKey($tree4->id);
        } else {
            $accountsQuery->where('tree3_id', $tree3->id);
        }

        $accounts = $accountsQuery->get()->keyBy('id');
        $accountIds = $accounts->keys()->all();

        $openings = Restriction::where('branch_id', $branchId)
            ->whereIn('tree4_id', $accountIds)
            ->where('date', '<', $start)
            ->groupBy('tree4_id')
            ->selectRaw('tree4_id, SUM(madin) as madin, SUM(dain) as dain')
            ->get()
            ->keyBy('tree4_id');

        $movements = Restriction::where('branch_id', $branchId)
            ->whereIn('tree4_id', $accountIds)
            ->whereBetween('date', [$start, $end])
            ->orderBy('date')
            ->orderBy('id')
            ->get()
            ->groupBy('tree4_id');

        $typeLabels = [
            1 => 'مبيعات',
            2 => 'مشتريات',
            3 => 'مردودات مبيعات',
            4 => 'مردودات مشتريات',
            5 => 'قيد عام',
            6 => 'قيد مركب',
            7 => 'رصيد افتتاحي',
            8 => 'ايرادات',
            9 => 'مصروفات',
            10 => 'منصرفات مشتريات خارجية',
        ];

        $ledgers = collect();

        foreach ($accounts as $id => $account) {
            $openingMadin = (float) ($openings->get($id)->madin ?? 0);
            $openingDain = (float) ($openings->get($id)->dain ?? 0);
            $openingNet = $openingMadin - $openingDain;

            $accountMovements = $movements->get($id, collect());

            if (! $tree4 && $accountMovements->isEmpty() && abs($openingNet) < 0.005) {
                continue;
            }

            $running = $openingNet;

            foreach ($accountMovements as $movement) {
                $running += (float) $movement->madin - (float) $movement->dain;
                $movement->running_balance = $running;
            }

            $ledgers->push((object) [
                'account' => $account,
                'opening' => $openingNet,
                'movements' => $accountMovements,
                'total_madin' => $accountMovements->sum('madin'),
                'total_dain' => $accountMovements->sum('dain'),
                'closing' => $running,
            ]);
        }

        return view('report.accounting.ledger_show', compact(
            'curencey',
            'start',
            'end',
            'tree4',
            'tree3',
            'ledgers',
            'typeLabels'
        ));
    }

    private function currency($id): Curencey
    {
        return Curencey::find($id)
            ?? Curencey::where('is_base', true)->first()
            ?? Curencey::first()
            ?? new Curencey(['name' => 'العملة الأساسية', 'amount' => 1, 'symbol' => '']);
    }
}
