@extends('layouts.app')

@section('css')
    <!--Internal   Notify -->
    <link href="{{ URL::asset('assets/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h5 class="content-title mb-0 my-auto"> إدارة النظام المحاسبي </h5><span
                    class="text-muted mt-1 tx-13 mr-2 mb-0">/ القيود المركبة</span>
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
                    @if ($errors->any())
                        <div class="alert alert-outline-warning" role="alert">
                            <button aria-label="Close" class="close" data-dismiss="alert" type="button">
                                <span aria-hidden="true">&times;</span></button>
                            @foreach ($errors->all() as $error)
                                <strong>خطأ!</strong> {{ $error }}
                            @endforeach
                        </div>
                    @endif
                    @if (session()->has('success_created'))
                        <script>
                            window.onload = function() {
                                notif({
                                    msg: " تم إضافة القيد بنجاح",
                                    type: "success"
                                })
                            }
                        </script>
                    @endif
                    @if (session()->has('success_deleted'))
                        <script>
                            window.onload = function() {
                                notif({
                                    msg: " تم حذف القيد بنجاح",
                                    type: "success"
                                })
                            }
                        </script>
                    @endif

                    <div class="d-flex justify-content-between gap-2">
                        @can('القيود المركبة')
                            <a href="{{ route('compound.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i>&nbsp;&nbsp;إضافة قيد مركب
                            </a>
                        @endcan

                        <a href="javascript:history.back()" class="btn btn-warning">
                            <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;رجوع
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap">
                            <thead>
                                <tr>
                                    <th>رقم القيد</th>
                                    <th>التاريخ</th>
                                    <th>البيان</th>
                                    <th>مدين</th>
                                    <th>دائن</th>
                                    <th>المبلغ</th>
                                    <th>أنشأ بواسطة</th>
                                    <th>العمليات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($operations as $operation)
                                    <tr>
                                        <td>{{ $operation->constant_number }}</td>
                                        <td>{{ $operation->date }}</td>
                                        <td>{{ $operation->node }}</td>
                                        <td>{{ $operation->madin_name }}</td>
                                        <td>{{ $operation->dain_name }}</td>
                                        <td>{{ number_format($operation->price, 2) }}</td>
                                        <td>{{ $operation->user }}</td>
                                        <td>
                                            <a href="{{ route('daily.show', $operation->constant_number) }}"
                                                class="btn btn-outline-info btn-sm" title="طباعة">
                                                <i class="fa fa-print"></i>&nbsp;&nbsp;طباعة
                                            </a>
                                            @if ($operation->id)
                                                <a href="{{ route('compound.edit', $operation->id) }}"
                                                    class="btn btn-outline-success btn-sm">
                                                    <i class="fa fa-edit"></i>&nbsp;&nbsp;تعديل
                                                </a>
                                                <form action="{{ route('compound.destroy', $operation->id) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('هل تريد حذف هذا القيد بالفعل؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="id" value="{{ $operation->id }}">
                                                    <button class="btn btn-outline-danger btn-sm" type="submit">
                                                        <i class="fa fa-trash"></i>&nbsp;&nbsp;حذف
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد قيود مركبة</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $operations->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('assets/js/modal.js') }}"></script>
    <!--Internal  Notify js -->
    <script src="{{ URL::asset('assets/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
