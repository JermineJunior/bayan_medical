<?php

namespace App\Http\Controllers;

use App\Models\Tree3;
use App\Models\Tree4;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;

class Tree4Controller extends Controller
{
    public function index()
    {
        $tree3s = Tree3::get();
        $tree4s = Tree4::orderBy('tree4_code')->get();

        foreach ($tree4s as $tree4) {
            $tree4->sub_accounts_count = $this->descendants($tree4)->count() - 1;
        }

        return view('tree4.index', compact('tree3s', 'tree4s'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tree4_name' => 'required|string|max:225|unique:tree4s,tree4_name',
            'tree3_id' => 'required|exists:tree3s,id',
        ]);

        $tree3 = Tree3::with('tree4')->orderByDesc('id')->first();

        Tree4::create([
            'tree4_name' => $request->tree4_name,
            'tree3_id' => $tree3->id,
            'tree4_code' => $tree3->tree4()->count() > 0 ? $tree3->tree4()->orderByDesc('id')->first()->tree4_code + 1 : $tree3->tree3_code * 100000 + 1,
            'tree3_code' => $tree3->tree3_code,
            'user_id' => Auth::id(),
        ]);
        return back()->with('success_created', 'Tree 4 created successfully.');
    }

    public function update(Tree4 $tree4, Request $request): RedirectResponse
    {
        $request->validate([
            'tree4_name' => 'required|string|max:225|unique:tree4s,tree4_name,' . $tree4->id,
        ]);

        $tree4->update([
            'tree4_name' => $request->tree4_name,
        ]);

        return back()->with('success_updated', 'Tree 4 updated successfully.');
    }

    public function destroy(Tree4 $tree4): RedirectResponse
    {
        $accounts = collect([$tree4]);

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

        return back()->with('success_deleted', 'Tree 4 deleted successfully.');
    }

    private function isProtectedAccount(Tree4 $tree4): bool
    {
        return in_array((int) $tree4->id, [3, 4, 14], true)
            || in_array((int) $tree4->tree4_code, [310100001, 31010001, 420100001, 520100001], true);
    }

    private function accountName(Tree4 $tree4): string
    {
        return $tree4->tree4_name;
    }

    private function descendants(Tree4 $tree4): Collection
    {
        return collect([$tree4]);
    }

    // public function select2(Request $request): JsonResponse
    // {
    //     $search = $request->get('q');
    //     $exclude = $request->input('exclude', []);
    //     // بدء الاستعلام الأساسي
    //     if ($search != null) {
    //         $query = Tree4::query();

    //         // الشرط الأساسي للحالة العامة
    //         $query->where('status', '=', '1');

    //         // البحث بالنص المدخل
    //         if (!empty($search)) {
    //             $query->where('tree4_name', 'like', '%' . $search . '%');
    //         }

    //         // استثناء الحساب المختار في "من حساب" إذا وجد
    //         if (!empty($exclude)) {
    //             $query->whereNotIn('id', $exclude);
    //         }

    //         // تنفيذ الاستعلام وجلب النتائج
    //         $tree4 = $query->get();

    //         // تنسيق النتائج لـ Select2
    //         $formattedResults = $tree4->map(function ($item) {
    //             return [
    //                 'id' => $item->id,
    //                 'text' => $item->tree4_name, // الحقل الذي سيظهر في Select2
    //             ];
    //         });
    //     }
    //     return response()->json($formattedResults);
    // }

    public function filter(Request $request)
    {
        if ($request->type == 'all') {
            $trees = Tree4::where('tree4_name', 'like', '%' . $request->q . '%')->get();
        } elseif ($request->type == 'customers') {
            $trees = Tree4::where('tree3_code', 1205)
                ->where('tree4_name', 'like', '%' . $request->q . '%')
                ->get();
        } elseif ($request->type == 'suppliers') {
            $trees = Tree4::where('tree3_code', 2301)
                ->where('tree4_name', 'like', '%' . $request->q . '%')
                ->get();
        } elseif ($request->type == 'cash') {
            $trees = Tree4::where('tree3_code', 1202)
                ->where('tree4_name', 'like', '%' . $request->q . '%')
                ->get();
        } elseif ($request->type == 'others') {
            $trees = Tree4::whereNotIn('tree3_code', [1205, 2301, 1202])
                ->where('tree4_name', 'like', '%' . $request->q . '%')
                ->get();
        } else {
            $trees = collect(); // لو ما لقى أي نوع
        }

        return response()->json($trees);
    }
}
