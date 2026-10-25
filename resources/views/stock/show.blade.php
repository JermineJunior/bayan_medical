@extends('layouts.app')
@section('css')
    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .hide-zero-check {
            padding-left: 0;
            padding-right: 1.5rem;
        }

        .hide-zero-check .custom-control-label::before,
        .hide-zero-check .custom-control-label::after {
            left: auto;
            right: -1.5rem;
        }

        @media print {
            .filter-form,
            .no-print {
                display: none !important;
            }
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto"> ادارة المخزن</h5><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    رصيد المخزن</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between gap-2">
                        <h5 class="content-title mb-0 my-auto">رصيد المخزن: {{ $stock->name }}</h5>
                        <div class="no-print">
                            <a href="{{ route('stock.index') }}" class="btn btn-warning">
                                <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;رجوع
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('stock.show', $stock->id) }}" class="filter-form mb-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="product_id">المنتج</label>
                                <select name="product_id" id="product_id" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach ($allProducts as $allProduct)
                                        <option value="{{ $allProduct->id }}"
                                            {{ request('product_id') == $allProduct->id ? 'selected' : '' }}>
                                            {{ $allProduct->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="search">بحث</label>
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="بحث بالاسم أو الباركود" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                <div class="hide-zero-check custom-control custom-checkbox mb-2">
                                    <input type="checkbox" name="hide_zero" id="hide_zero" value="1"
                                        class="custom-control-input" {{ request('hide_zero') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="hide_zero">إخفاء المنتجات برصيد صفر</label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <button type="submit" class="btn btn-primary ml-2">بحث</button>
                            <a href="{{ route('stock.show', $stock->id) }}" class="btn btn-secondary ml-2">مسح</a>
                            <button type="button" class="btn btn-info" onclick="window.print()">
                                <i class="fa fa-print"></i>&nbsp;&nbsp;طباعة
                            </button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table text-md-nowrap">
                            <thead>
                                <tr>
                                    <th class="wd-5p border-bottom-0">#</th>
                                    <th class="wd-15p border-bottom-0">الباركود</th>
                                    <th class="wd-25p border-bottom-0">المنتج</th>
                                    <th class="wd-20p border-bottom-0">الفئة</th>
                                    <th class="wd-15p border-bottom-0">الكمية الحالية</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr class="{{ $product->pivot->quantity <= 0 ? 'text-danger' : '' }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $product->barcode }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category->name ?? '-' }}</td>
                                        <td>{{ $product->qty_text }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد منتجات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="tx-12 tx-gray-500 mt-2">
                        عدد المنتجات المعروضة: {{ $products->count() }}
                    </div>
                </div>
            </div>
        </div>
        <!--/div-->
        <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection

@section('js')
    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script>
        $('#product_id').select2();
    </script>
@endsection
