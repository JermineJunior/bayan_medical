<?php

namespace App\Http\Controllers;

use App\Models\Tree1;
use App\Models\Tree2;
use App\Models\Tree3;
use App\Models\Tree4;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Tree2Controller extends Controller
{
    public function index():View
    {
        $tree1s = Tree1::get();
        $tree2s = Tree2::with('tree3.tree4')->orderBy('tree2_code')->get();

        foreach ($tree2s as $tree2) {
            $tree2->sub_accounts_count = $this->descendants($tree2)->count() - 1;
        }

        return view('tree2.index',compact('tree1s', 'tree2s'));
    }

    public function store(Request $request):RedirectResponse
    {
        $request->validate([
            'tree1_id' =>'required|exists:tree1s,id',
            'tree2_name' =>'required|string|max:255|unique:tree2s,tree2_name',
        ]);

        $tree1 = Tree1::with('tree2')->whereId($request->tree1_id)->orderByDesc('id')->first();
                Tree2::create([
                    'tree1_id' => $tree1->id,
                    'tree2_name' => $request->tree2_name,
                    'tree2_code' => $tree1->tree2()->count() > 0 ? $tree1->tree2()->orderByDesc('id')->first()->tree2_code + 1 : ( $tree1->tree1_code * 10 ) + 1,
                    'tree1_code' => $tree1->tree1_code,
                ]);

                return back()->with('success_created','success created');
    }

    public function update(Tree2 $tree2, Request $request):RedirectResponse
    {
        $request->validate([
            'tree2_name' => 'required|string|max:255|unique:tree2s,tree2_name,'.$tree2->id,
        ]);

        $tree2->update([
            'tree2_name' => $request->get('tree2_name')
        ]);

        return back()->with('success_updated','success updated');
    }

    public function destroy(Tree2 $tree2): RedirectResponse
    {
        $accounts = $this->descendants($tree2);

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

        return back()->with('success_deleted', 'Tree 2 deleted successfully');
    }

    private function descendants(Tree2 $tree2): Collection
    {
        $tree2->loadMissing('tree3.tree4');

        $accounts = collect();

        foreach ($tree2->tree3 as $tree3) {
            foreach ($tree3->tree4 as $tree4) {
                $accounts->push($tree4);
            }

            $accounts->push($tree3);
        }

        $accounts->push($tree2);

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
