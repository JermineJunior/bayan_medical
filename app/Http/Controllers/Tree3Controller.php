<?php

namespace App\Http\Controllers;

use App\Models\Tree2;
use App\Models\Tree3;
use App\Models\Tree4;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Tree3Controller extends Controller
{
    public function index(): View
    {
        $tree2s = Tree2::get();
        $tree3s = Tree3::with('tree4')->orderBy('tree3_code')->get();

        foreach ($tree3s as $tree3) {
            $tree3->sub_accounts_count = $this->descendants($tree3)->count() - 1;
        }

        return view('tree3.index', compact('tree2s', 'tree3s'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tree2_id' => 'required|exists:tree2s,id',
            'tree3_name' => 'required|string|max:255|unique:tree3s,tree3_name',
        ]);

        $tree2 = Tree2::with('tree3')->whereId($request->tree2_id)->orderByDesc('id')->first();
        Tree3::create([
            'tree2_id' => $tree2->id,
            'tree3_name' => $request->tree3_name,
            'tree3_code' => $tree2->tree3()->count() > 0 ? $tree2->tree3()->orderByDesc('id')->first()->tree3_code + 1 : $tree2->tree2_code * 100 + 1,
            'tree2_code' => $tree2->tree2_code,
        ]);

        return back()->with('success_created', 'success created');
    }

    public function update(Tree3 $tree3, Request $request): RedirectResponse
    {
        $request->validate([
            'tree3_name' => 'required|string|max:255|unique:tree3s,tree3_name,' . $tree3->id,
        ]);

        $tree3->update([
            'tree3_name' => $request->get('tree3_name'),
        ]);

        return back()->with('success_updated', 'success updated');
    }

    public function destroy(Tree3 $tree3): RedirectResponse
    {
        $accounts = $this->descendants($tree3);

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

        return back()->with('success_deleted', 'Tree 3 deleted successfully');
    }

    private function descendants(Tree3 $tree3): Collection
    {
        $tree3->loadMissing('tree4');

        $accounts = collect();

        foreach ($tree3->tree4 as $tree4) {
            $accounts->push($tree4);
        }

        $accounts->push($tree3);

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
