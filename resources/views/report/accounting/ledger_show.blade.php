@extends('layouts.app')
@section('css')
    <link rel="stylesheet"
        href="{{ asset('assets/css/print-document.css') }}?v={{ filemtime(public_path('assets/css/print-document.css')) }}">
    <style>
        .num {
            text-align: right;
            direction: ltr;
            white-space: nowrap;
        }

        .table thead th {
            text-align: right;
        }

        .ledger-account-title {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        @media print {
            .no-print,
            #print_Button {
                display: none !important;
            }

            @page {
                size: A4 portrait;
                margin: 8mm;
            }

            .print-page {
                min-height: calc(100vh - 16mm);
            }

            .table {
                width: 100% !important;
            }

            .table thead {
                display: table-header-group;
            }

            .table tr {
                page-break-inside: avoid;
            }

            .ledger-block {
                page-break-inside: auto;
            }
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto">التقارير المحاسبية</h5><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ دفتر الاستاذ</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @php
        $rate = $curencey->amount ?: 1;
        $fmt = fn($value) => number_format((float) $value / $rate, 2) . ' ' . $curencey->symbol;
        $balanceLabel = function ($value) use ($fmt) {
            if ($value > 0.004) {
                return $fmt($value) . ' مدين';
            }
            if ($value < -0.004) {
                return $fmt(abs($value)) . ' دائن';
            }
            return $fmt(0);
        };
    @endphp

    <!-- row -->
    <div class="row row-sm">
        <div class="col-md-12 col-xl-12">
            <div class="main-content-body-invoice print-page" id="print">
                <div class="card card-invoice">
                    <div class="card-body">
                        <div class="invoice-header">
                            <h1 class="invoice-title">دفتر الاستاذ <span></span>
                                <div class="col-md">
                                    <p class="invoice-info-row" style="font-size: 14px"><span>الفترة :</span>
                                        {{ $start }} - {{ $end }}<span></span></p>
                                    <p class="invoice-info-row" style="font-size: 14px"><span>العملة :</span>
                                        {{ $curencey->name }} ({{ $curencey->symbol }})<span></span></p>
                                    @if ($tree4)
                                        <p class="invoice-info-row" style="font-size: 14px"><span>الحساب :</span>
                                            {{ $tree4->tree4_name }} ({{ $tree4->tree4_code }})<span></span></p>
                                    @elseif ($tree3)
                                        <p class="invoice-info-row" style="font-size: 14px"><span>المجموعة :</span>
                                            {{ $tree3->tree3_name }} ({{ $tree3->tree3_code }})<span></span></p>
                                    @endif
                                </div>
                            </h1>
                            <div class="billed-from">
                                @if (GeneralSiteSettings('logo'))
                                    <div class="col"> <img class="img-bill" style="width: 240px; height: 240px;"
                                            src="{{ asset('image/logo/' . GeneralSiteSettings('logo')) }}" /> </div>
                                @endif
                                <br />
                                <h5>{{ GeneralSiteSettings('name') }}</h5>
                                <p>
                                    هاتف : {{ GeneralSiteSettings('phone') }}</br>
                                    البريد الإلكتروني:{{ GeneralSiteSettings('email') }}</p>
                            </div><!-- billed-from -->
                        </div><!-- invoice-header -->

                        @forelse ($ledgers as $ledger)
                            <div class="card ledger-block">
                                <div class="card-header bg-light">
                                    <h5 class="ledger-account-title">
                                        {{ $ledger->account->tree4_name }} ({{ $ledger->account->tree4_code }})
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mg-b-0 text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th style="font-size:14px">التاريخ</th>
                                                    <th style="font-size:14px">رقم القيد</th>
                                                    <th style="font-size:14px">نوع العملية</th>
                                                    <th style="font-size:14px">البيان</th>
                                                    <th style="font-size:14px">مدين</th>
                                                    <th style="font-size:14px">دائن</th>
                                                    <th style="font-size:14px">الرصيد</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="table-light">
                                                    <td colspan="4"><strong>رصيد افتتاحي</strong></td>
                                                    <td class="num"></td>
                                                    <td class="num"></td>
                                                    <td class="num"><strong>{{ $balanceLabel($ledger->opening) }}</strong>
                                                    </td>
                                                </tr>

                                                @foreach ($ledger->movements as $movement)
                                                    <tr>
                                                        <td>{{ $movement->date }}</td>
                                                        <td>{{ $movement->constant_number }}</td>
                                                        <td>{{ $typeLabels[$movement->type] ?? $movement->type }}</td>
                                                        <td>{{ $movement->node }}</td>
                                                        <td class="num">{{ $fmt($movement->madin) }}</td>
                                                        <td class="num">{{ $fmt($movement->dain) }}</td>
                                                        <td class="num">{{ $balanceLabel($movement->running_balance) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-secondary">
                                                    <td colspan="4"><strong>الإجمالي</strong></td>
                                                    <td class="num"><strong>{{ $fmt($ledger->total_madin) }}</strong></td>
                                                    <td class="num"><strong>{{ $fmt($ledger->total_dain) }}</strong></td>
                                                    <td class="num"><strong>{{ $balanceLabel($ledger->closing) }}</strong>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div><!-- bd -->
                                </div><!-- bd -->
                            </div>
                        @empty
                            <div class="alert alert-info text-center">
                                لا توجد حركات أو أرصدة افتتاحية لهذا النطاق.
                            </div>
                        @endforelse

                        <div class="mt-3 no-print">
                            <a href="{{ route('ledger.index') }}" class="btn btn-warning">
                                <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;رجوع
                            </a>
                            <button type="button" class="btn btn-primary float-left mr-2" id="print_Button"
                                onclick="window.print()">
                                <i class="mdi mdi-printer ml-1"></i> طبـاعة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- COL-END -->
    </div>
    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
