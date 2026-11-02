@extends('layouts.app')

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto">لوحة المالية</h5>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    @php
        $monthName = \Carbon\Carbon::now()->locale('ar')->monthName;
    @endphp

    <!-- row -->
    <div class="row row-sm">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card overflow-hidden sales-card bg-primary-gradient">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <h4 class="mb-3 tx-12 text-white"><i class="fas fa-arrow-down"></i>المقبوضات هذا الشهر
                        ({{ $monthName }})</h4>
                    <div class="d-flex">
                        <div class="">
                            <p class="tx-16 font-weight-bold mb-1 text-white">
                                {{ number_format($monthReceipts, 2) }} {{ $currencySymbol }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card overflow-hidden sales-card bg-danger-gradient">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <h4 class="mb-3 tx-12 text-white"><i class="fas fa-arrow-up"></i>المدفوعات هذا الشهر
                        ({{ $monthName }})</h4>
                    <div class="d-flex">
                        <div class="">
                            <p class="tx-16 font-weight-bold mb-1 text-white">
                                {{ number_format($monthPayments, 2) }} {{ $currencySymbol }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card overflow-hidden sales-card bg-success-gradient">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <h4 class="mb-3 tx-12 text-white"><i class="fas fa-money-bill-wave"></i>رصيد الخزن والبنوك</h4>
                    <div class="d-flex">
                        <div class="">
                            <p class="tx-16 font-weight-bold mb-1 text-white">
                                {{ number_format($cashBalance, 2) }} {{ $currencySymbol }}
                            </p>
                            <p class="tx-12 mb-0 text-white">
                                الخزن: {{ number_format($safeBalance, 2) }} {{ $currencySymbol }}
                                &nbsp;|&nbsp;
                                البنوك: {{ number_format($bankBalance, 2) }} {{ $currencySymbol }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card overflow-hidden sales-card bg-warning-gradient">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <h4 class="mb-3 tx-12 text-white"><i class="fas fa-book"></i>عدد القيود هذا الشهر
                        ({{ $monthName }})</h4>
                    <div class="d-flex">
                        <div class="">
                            <p class="tx-16 font-weight-bold mb-1 text-white">
                                {{ $journalCount }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->

    <!-- row: charts -->
    <div class="row row-sm">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
                    <h4 class="card-title mb-0">المقبوضات والمدفوعات خلال السنة</h4>
                </div>
                <div class="card-body" style="width: 98%">
                    {!! $cashFlowChart->container() !!}
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
                    <h4 class="card-title mb-0">ارصدة الخزن والبنوك</h4>
                </div>
                <div class="card-body" style="width: 98%">
                    {!! $accountBalanceChart->container() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->

    <!-- row: chart of accounts -->
    <div class="row row-sm">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <p class="tx-12 text-muted mb-1">عدد حسابات المستوى الاول</p>
                    <h4 class="mb-0">{{ $treeCounts['tree1'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <p class="tx-12 text-muted mb-1">عدد حسابات المستوى الثاني</p>
                    <h4 class="mb-0">{{ $treeCounts['tree2'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <p class="tx-12 text-muted mb-1">عدد حسابات المستوى الثالث</p>
                    <h4 class="mb-0">{{ $treeCounts['tree3'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <p class="tx-12 text-muted mb-1">عدد حسابات المستوى الرابع</p>
                    <h4 class="mb-0">{{ $treeCounts['tree4'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
                    <h4 class="card-title mb-0">ملخص الشجرة المحاسبية</h4>
                </div>
                <div class="card-body">
                    @if (abs($balanceDifference) > 0.01)
                        <div class="alert alert-danger" role="alert">
                            القيود غير متوازنة، الفرق = {{ number_format($balanceDifference, 2) }}
                            {{ $currencySymbol }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>الكود</th>
                                    <th>الحساب</th>
                                    <th>إجمالي المدين</th>
                                    <th>إجمالي الدائن</th>
                                    <th>الرصيد</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($treeSummary as $row)
                                    @php
                                        $rowBalance = $row->total_debit - $row->total_credit;
                                    @endphp
                                    <tr>
                                        <td>{{ $row->code }}</td>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ number_format($row->total_debit, 2) }} {{ $currencySymbol }}</td>
                                        <td>{{ number_format($row->total_credit, 2) }} {{ $currencySymbol }}</td>
                                        <td>
                                            {{ number_format(abs($rowBalance), 2) }} {{ $currencySymbol }}
                                            {{ $rowBalance >= 0 ? 'مدين' : 'دائن' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد بيانات</td>
                                    </tr>
                                @endforelse
                                <tr class="font-weight-bold">
                                    <td colspan="2">الإجمالي</td>
                                    <td>{{ number_format($totalDebit, 2) }} {{ $currencySymbol }}</td>
                                    <td>{{ number_format($totalCredit, 2) }} {{ $currencySymbol }}</td>
                                    <td>
                                        {{ number_format(abs($balanceDifference), 2) }} {{ $currencySymbol }}
                                        {{ $balanceDifference >= 0 ? 'مدين' : 'دائن' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->

    <!-- row: latest activity -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header bg-transparent pd-b-0 pd-t-20 bd-b-0">
                    <h4 class="card-title mb-0">آخر العمليات المالية</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>رقم القيد</th>
                                    <th>النوع</th>
                                    <th>البيان</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestActivities as $activity)
                                    <tr>
                                        <td>{{ $activity->date }}</td>
                                        <td>{{ $activity->constant_number }}</td>
                                        <td>{{ $typeLabels[$activity->type] ?? $activity->type }}</td>
                                        <td>{{ $activity->node }}</td>
                                        <td>{{ number_format($activity->amount, 2) }} {{ $currencySymbol }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد عمليات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {!! $cashFlowChart->script() !!}
    {!! $accountBalanceChart->script() !!}
@endsection
