@extends('layouts.app')
@section('css')
    <style>
        @media print {
            #print_Button {
                display: none !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
            }
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">الحسابات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ كشف حساب
                </span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @php
        $balanceText = function ($value) use ($curencey) {
            $text = number_format(abs($value) / $curencey->amount, 2) . ' ' . $curencey->symbol;

            if ($value > 0) {
                $text .= ' عليه';
            } elseif ($value < 0) {
                $text .= ' له';
            }

            return $text;
        };
    @endphp
    <!-- row -->
    <div class="row row-sm">
        <div class="col-md-12 col-xl-12">
            <div class=" main-content-body-invoice" id="print"> <!-- print begins here  -->
                <div class="card card-invoice">
                    <div class="card-body">
                        <div class="invoice-header">

                            <h1 class="invoice-title"> كشف حساب :
                                @if ($accountLevel)
                                    [مستوى {{ $accountLevel }}]
                                @endif
                                {{ $accountName }} <span></span>
                                <div class="col-md">
                                    <p><span> &nbsp;</span>&nbsp; <span>&nbsp;</span></p>
                                    <p><span> &nbsp;</span>&nbsp; <span>&nbsp;</span></p>
                                    <p class="invoice-info-row" style="font-size: 14px"><span>تاريخ البداية :</span>
                                        {{ $start }}<span></span></p>
                                    <p class="invoice-info-row" style="font-size: 14px"><span>تاريخ النهاية :</span>
                                        {{ $end }}<span></span></p>
                                    <p class="invoice-info-row" style="font-size: 14px"><span>الرصيد الافتتاحي :</span>
                                        {{ $balanceText($blance) }}<span></span></p>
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
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        @if ($summary)
                                            <table class="table table-striped table-bordered mg-b-0 text-md-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th style="font-size:14px">كود الحساب</th>
                                                        <th style="font-size:14px">اسم الحساب</th>
                                                        <th style="font-size:14px">الرصيد الافتتاحي</th>
                                                        <th style="font-size:14px">مدين الفترة</th>
                                                        <th style="font-size:14px">دائن الفترة</th>
                                                        <th style="font-size:14px">الرصيد الختامي</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($summaryRows as $row)
                                                        <tr>
                                                            <td>{{ $row->tree4_code }}</td>
                                                            <td>{{ $row->tree4_name }}</td>
                                                            <td>{{ $balanceText($row->opening_balance) }}</td>
                                                            <td class="text-danger">
                                                                {{ number_format($row->period_madin / $curencey->amount, 2) }}
                                                                {{ $curencey->symbol }}</td>
                                                            <td class="text-success">
                                                                {{ number_format($row->period_dain / $curencey->amount, 2) }}
                                                                {{ $curencey->symbol }}</td>
                                                            <td>{{ $balanceText($row->closing_balance) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center">لا توجد حركات</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="2">الإجمالي</th>
                                                        <th>{{ $balanceText($summaryTotals->opening) }}</th>
                                                        <th class="text-danger">
                                                            {{ number_format($summaryTotals->madin / $curencey->amount, 2) }}
                                                            {{ $curencey->symbol }}</th>
                                                        <th class="text-success">
                                                            {{ number_format($summaryTotals->dain / $curencey->amount, 2) }}
                                                            {{ $curencey->symbol }}</th>
                                                        <th>{{ $balanceText($summaryTotals->closing) }}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        @else
                                            <table class="table table-striped mg-b-0 text-md-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th style="font-size:14px">متسلسل</th>
                                                        @if (!$isTree4)
                                                            <th style="font-size:14px">الحساب</th>
                                                        @endif
                                                        <th style="font-size:14px">رقم العملية</th>
                                                        <th style="font-size:14px">نوع العملية</th>
                                                        <th style="font-size:14px">الجهة</th>
                                                        <th style="font-size:14px">التاريخ</th>
                                                        <th style="font-size:14px">المبلغ المدين</th>
                                                        <th style="font-size:14px">المبلغ الدائن</th>
                                                        <th style="font-size:14px">البيان</th>
                                                        <th style="font-size:14px">الرصيد</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach ($operations as $operation)
                                                        <tr>
                                                            <th scope="row">{{ $loop->iteration }}</th>
                                                            @if (!$isTree4)
                                                                <td>{{ $operation->tree4->tree4_name ?? '' }}</td>
                                                            @endif
                                                            <td>{{ $operation->constant_number }}</td>
                                                            @if ($operation->type == 1)
                                                                <td> مبيعات</td>
                                                            @elseif($operation->type == 2)
                                                                <td> مشتريات </td>
                                                            @elseif($operation->type == 3)
                                                                <td> مردودات مبيعات </td>
                                                            @elseif($operation->type == 4)
                                                                <td>مردودات مشتريات </td>
                                                            @elseif($operation->type == 5)
                                                                <td>قيد عام </td>
                                                            @elseif($operation->type == 6)
                                                                <td>قيد مركب </td>
                                                            @elseif($operation->type == 7)
                                                                <td> رصيد افتتاحي </td>
                                                            @elseif($operation->type == 8)
                                                                <td> ايرادات </td>
                                                            @elseif($operation->type == 9)
                                                                <td>مصروفات</td>
                                                            @elseif($operation->type == 10)
                                                                <td>منصرفات مشتريات خارجية</td>
                                                            @endif
                                                            <td>{{ $operation->tree4->tree4_name ?? '' }}
                                                            </td>
                                                            <td>{{ $operation->date }}</td>
                                                            <td>
                                                                @if ($operation->madin > 0)
                                                                    {{ number_format($operation->madin / $curencey->amount, 2) }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($operation->dain > 0)
                                                                    {{ number_format($operation->dain / $curencey->amount, 2) }}
                                                                    {{ $curencey->symbol }}
                                                                @endif
                                                            </td>
                                                            <td>{{ $operation->node }}</td>
                                                            <td>{{ $balanceText($operation->balance) }}</td>
                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        @endif
                                    </div><!-- bd -->

                                </div><!-- bd -->
                            </div><!-- bd -->
                        </div>
                        @if (!$summary)
                            <div class="col-xl-12">
                                <div class="card mg-b-20">
                                    <div class="card-body">
                                        <span></span>
                                        <div class="table-responsive">
                                            <table class="table table-bordered mg-b-0 text-md-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th style="font-size:14px">الرصيد الافتتاحي</th>
                                                        <th style="font-size:14px">إجمالي المدين</th>
                                                        <th style="font-size:14px">إجمالي الدائن</th>
                                                        <th style="font-size:14px">الرصيد الختامي</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ $balanceText($blance) }}</td>
                                                        <td class="text-danger">
                                                            {{ number_format($total_madin / $curencey->amount, 2) }}
                                                            {{ $curencey->symbol }}</td>
                                                        <td class="text-success">
                                                            {{ number_format($total_dain / $curencey->amount, 2) }}
                                                            {{ $curencey->symbol }} </td>
                                                        <td>{{ $balanceText($closing) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        </br>
                        <button class="btn btn-primary float-left mt-3 mr-2" id="print_Button" onclick="printDiv()">
                            <i class="mdi mdi-printer ml-1"></i> طبـاعة </button>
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
@section('js')
    <!--Internal  Chart.bundle js -->
    <script src="{{ URL::asset('assets/plugins/chart.js/Chart.bundle.min.js') }}"></script>
    <script>
        function printDiv() {
            var printContents = document.getElementById('print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
@endsection
