@extends('layouts.app')
@section('css')
    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <style>
        @media print {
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
                <h5 class="content-title mb-0 my-auto"> التقارير المحاسبية </h5><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ دفتر الاستاذ</span>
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
                        <h5 class="content-title mb-0 my-auto"> تقرير دفتر الاستاذ :</h5>

                        <a href="javascript:history.back()" class="btn btn-warning no-print">
                            <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;رجوع
                        </a>
                    </div>
                    <div class="col-lg-12 col-md-12">
                        <div class="card-body">
                            @if (session('error'))
                                <div class="alert alert-danger no-print">{{ session('error') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger no-print">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form method="GET" action="{{ route('ledger.show') }}" id="ledger-form"
                                class="form-horizontal form-label-left no-print">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label> الحساب </label>
                                        <select name="tree4_id" id="tree4_id" class="form-control select2">
                                            <option value="" id="all_group_accounts"
                                                {{ old('tree4_id') ? '' : 'selected' }}>كل حسابات المجموعة</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}"
                                                    data-tree3="{{ $account->tree3_id }}"
                                                    {{ old('tree4_id') == $account->id ? 'selected' : '' }}>
                                                    {{ $account->tree4_name }} - {{ $account->tree4_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label> المجموعة </label>
                                        <select name="tree3_id" id="tree3_id" class="form-control select2">
                                            <option value="">-- من فضلك اختر المجموعة --</option>
                                            @foreach ($groups as $group)
                                                <option value="{{ $group->id }}"
                                                    {{ old('tree3_id') == $group->id ? 'selected' : '' }}>
                                                    {{ $group->tree3_name }} - {{ $group->tree3_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العملة</label>
                                        <select name="curencey_id" id="curencey_id" class="form-control" required>
                                            @foreach ($curenceies as $curencey)
                                                <option value="{{ $curencey->id }}"
                                                    {{ $curencey->is_base ? 'selected' : '' }}>{{ $curencey->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <br>
                                    <div class="col">
                                        <span class="tx-danger">*</span><label for="inputName" class="control-label">
                                            تاريخ البداية
                                        </label>
                                        <input type="date" name="start"
                                            value="{{ old('start', date('Y-m-d')) }}" class="form-control" required>
                                    </div>
                                    <br>
                                    <div class="col">
                                        <span class="tx-danger">*</span><label for="inputName" class="control-label">
                                            تاريخ النهاية
                                        </label>
                                        <input type="date" name="end" value="{{ old('end', date('Y-m-d')) }}"
                                            class="form-control" required>
                                    </div>
                                </div>
                                <br>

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
                width: '100%'
            });

            function toggleAllGroupAccounts() {
                var hasGroup = $('#tree3_id').val() !== '';
                var $allOption = $('#tree4_id option[value=""]');

                $allOption.prop('disabled', !hasGroup);

                if (hasGroup && !$('#tree4_id').val()) {
                    $allOption.prop('selected', true);
                }

                $('#tree4_id').trigger('change.select2');
            }

            $('#tree3_id').on('change', function() {
                toggleAllGroupAccounts();
            });

            toggleAllGroupAccounts();

            $('#ledger-form').on('submit', function(e) {
                if (!$('#tree4_id').val() && !$('#tree3_id').val()) {
                    e.preventDefault();
                    alert('يجب اختيار حساب أو مجموعة');
                }
            });
        });
    </script>
@endsection
