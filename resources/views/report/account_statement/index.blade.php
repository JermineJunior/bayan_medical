@extends('layouts.app')
@section('css')
    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto"> التقارير المحاسبية </h5><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ تقرير كشف حساب</span>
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
                        <h5 class="content-title mb-0 my-auto"> تقرير كشف حساب :</h5>

                        <a href="javascript:history.back()" class="btn btn-warning">
                            <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;رجوع
                        </a>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="card-body">
                            <form method="POST" action="{{ route('account.statement.show') }}" id="demo-form2"
                                class="form-horizontal form-label-left">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <span class="tx-danger">*</span><label> الحساب
                                        </label>
                                        <select name="tree4" id="tree4" class="form-control select2" required>
                                            <option value="">-- من فضلك اختر حساب --</option>
                                            <option value="عام">عام - كشف حساب عام</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->value }}">{{ $account->label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العملة</label>
                                        <select name="curencey_id" id="curencey_id" class="form-control" required>
                                            @foreach ($curenceies as $curencey)
                                                <option value="{{ $curencey->id }}" {{ $curencey->is_base ? 'selected' : '' }}>{{ $curencey->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <br>
                                    <div class="col">
                                        <span class="tx-danger">*</span><label for="inputName" class="control-label"> تاريخ
                                            البداية
                                        </label>
                                        <input type="date" name="start" value="<?php echo date('Y-m-d'); ?>"
                                            class="form-control" required>
                                    </div>
                                    </br>
                                    <div class="col">
                                        <span class="tx-danger">*</span><label for="inputName" class="control-label"> تاريخ
                                            النهاية
                                        </label>
                                        <input type="date" name="end" value="<?php echo date('Y-m-d'); ?>"
                                            class="form-control" required>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="form-check flex gap-3">
                                            <input type="checkbox" name="detailed" id="detailed" value="1"
                                                class="form-check-input "/>
                                            <label class="form-check-label mr-3" for="detailed" >تفصيلي</label>
                                        </div>
                                    </div>
                                </div>
                                </br>

                                @include('report.partials.quick_date_filters')
                                <div class="d-flex justify-content-center">
                                    <button type="submit" class="btn btn-primary"> بـحـث</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--/div-->
        <!-- row closed -->
    </div>
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('assets/js/advanced-form-elements.js') }}"></script>
    <!-- Internal form-elements js -->
    <script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "-- من فضلك اختر حساب --",
                width: '100%'
            });

            function toggleDetailed() {
                let value = $('#tree4').val();
                let isTree4 = value && value.indexOf('tree4:') === 0;

                if (isTree4) {
                    $('#detailed').prop('checked', false).prop('disabled', true);
                } else {
                    $('#detailed').prop('disabled', false);
                }
            }

            $('#tree4').on('change', toggleDetailed);
            toggleDetailed();
        });
    </script>
@endsection
