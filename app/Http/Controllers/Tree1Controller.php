<?php

namespace App\Http\Controllers;

use App\Models\Tree1;
use App\Models\Tree3;
use App\Models\Tree4;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

class Tree1Controller extends Controller
{
    public function index(): View
    {
        $tree1s = Tree1::with('tree2.tree3.tree4')->get();

        foreach ($tree1s as $tree1) {
            $tree1->sub_accounts_count = $this->descendants($tree1)->count() - 1;
        }

        return view('tree1.index', compact('tree1s'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tree1_name' => 'required|string|max:255|unique:tree1s,tree1_name',
        ]);

        $tree1_code = Tree1::max('tree1_code') + 1;

        Tree1::create([
            'tree1_code' => $tree1_code,
            'tree1_name' => $request->tree1_name,
        ]);
        return back()->with('success_created', 'Tree 1 created successfully');
    }

    public function update(Tree1 $tree1, Request $request):RedirectResponse
    {
        $request->validate([
            'tree1_name' =>'required|string|max:255|unique:tree1s,tree1_name,'. $tree1->id,
        ]);

        $tree1->tree1_name = $request->tree1_name;
        $tree1->save();

        return back()->with('success_updated', 'Tree 1 updated successfully');
    }

    public function destroy(Tree1 $tree1): RedirectResponse
    {
        $accounts = $this->descendants($tree1);

        foreach ($accounts as $account) {
            if ($this->isProtectedAccount($account)) {
                return back()->withErrors('لا يمكن حذف الحساب «' . $this->accountName($account) . '» لأنه حساب أساسي في النظام.');
            }

            if ($account instanceof Tree4 && $account->hasUsage()) {
                return back()->withErrors('لا يمكن حذف الحساب «' . $this->accountName($account) . '» لوجود عمليات أو سجلات مرتبطة به.');
            }
        }

        DB::beginTransaction();

        try {
            foreach ($accounts as $account) {
                $account->delete();
            }

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            return back()->withErrors('تعذر حذف الحساب لوجود سجلات مرتبطة به.');
        }

        return back()->with('success_deleted', 'Tree 1 deleted successfully');
    }

    private function descendants(Tree1 $tree1): Collection
    {
        $tree1->loadMissing('tree2.tree3.tree4');

        $accounts = collect();

        foreach ($tree1->tree2 as $tree2) {
            foreach ($tree2->tree3 as $tree3) {
                foreach ($tree3->tree4 as $tree4) {
                    $accounts->push($tree4);
                }

                $accounts->push($tree3);
            }

            $accounts->push($tree2);
        }

        $accounts->push($tree1);

        return $accounts;
    }

    private function isProtectedAccount($account): bool
    {
        if ($account instanceof Tree3) {
            return in_array((int) $account->tree3_code, [1202, 1203, 1205, 1206, 2301, 5301], true);
        }

        if ($account instanceof Tree4) {
            return in_array((int) $account->id, [3, 4, 14], true)
                || in_array((int) $account->tree4_code, [310100001, 31010001, 420100001, 520100001], true);
        }

        return false;
    }

    private function accountName($account): string
    {
        return $account->tree4_name ?? $account->tree3_name ?? $account->tree2_name ?? $account->tree1_name ?? '';
    }
}
