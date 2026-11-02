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
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto">التقارير المحاسبية</h5><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ ميزان المراجعة</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <div class="row row-sm">
        <div class="col-md-12 col-xl-12">
            <div class="main-content-body-invoice print-page" id="print">
                <div class="card card-invoice">
                    <div class="card-body">
                        <div class="invoice-header">
                            <h1 class="invoice-title">ميزان المراجعة <span></span></h1>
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

                        @if (abs($total_madin_amount - $total_dain_amount) > 0.01)
                            <div class="alert alert-danger" role="alert">
                                <strong>الميزان غير متوازن، الفرق =
                                    {{ number_format(abs($total_madin_amount - $total_dain_amount), 2) }}</strong>
                            </div>
                        @endif

                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mg-b-0 text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th style="font-size:14px">#</th>
                                                    <th style="font-size:14px">كود الحساب</th>
                                                    <th style="font-size:14px">اسم الحساب</th>
                                                    <th style="font-size:14px">إجمالي المدين</th>
                                                    <th style="font-size:14px">إجمالي الدائن</th>
                                                    <th style="font-size:14px">الرصيد</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($items as $item)
                                                    <tr>
                                                        <th scope="row">{{ $loop->iteration }}</th>
                                                        <td>{{ $item->tree2_code }}</td>
                                                        <td>{{ $item->tree2_name }}</td>
                                                        <td class="num">{{ number_format($item->total_madin, 2) }}</td>
                                                        <td class="num">{{ number_format($item->total_dain, 2) }}</td>
                                                        <td class="num">
                                                            @if ($item->total_deferend > 0)
                                                                {{ number_format($item->total_deferend, 2) }} مدين
                                                            @elseif ($item->total_deferend < 0)
                                                                <span class="text-danger">
                                                                    {{ number_format(abs($item->total_deferend), 2) }}
                                                                    دائن
                                                                </span>
                                                            @else
                                                                {{ number_format(0, 2) }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center">لا توجد حركات</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-secondary">
                                                    <td colspan="3"><strong>الإجمالي العام</strong></td>
                                                    <td class="num">
                                                        <strong>{{ number_format($total_madin_amount, 2) }}</strong>
                                                    </td>
                                                    <td class="num">
                                                        <strong>{{ number_format($total_dain_amount, 2) }}</strong>
                                                    </td>
                                                    <td class="num">
                                                        <strong>
                                                            @if ($total_deferend_amount > 0)
                                                                {{ number_format($total_deferend_amount, 2) }} مدين
                                                            @elseif ($total_deferend_amount < 0)
                                                                <span class="text-danger">
                                                                    {{ number_format(abs($total_deferend_amount), 2) }}
                                                                    دائن
                                                                </span>
                                                            @else
                                                                {{-- {{ number_format(0, 2) }} --}}
                                                                <p class="text-success">متزن</p>
                                                            @endif
                                                        </strong>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div><!-- bd -->
                                </div><!-- bd -->
                            </div><!-- bd -->
                        </div>

                        <div class="mt-3 no-print">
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
