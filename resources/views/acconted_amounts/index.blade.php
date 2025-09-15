@extends('layouts.user_app')
@section('title', 'القيم المحتسبة')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">القيم المحتسبة</a></li>
@endsection

@section('buttons')

<div class="btn-group" dir="rtl">
    <a href="{{ route('acconted_amounts.index',['print'=>1]) }}" class="btn btn-sm btn-danger"><i class="mdi mdi-printer mx-2"></i>طباعة</a>
    <a href="{{ route('acconted_amounts.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف
        جديد
    </a>
</div>
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">

            <div class="card-body table-responsive">
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الإشاري</th>
                            <th>إشاري التعهد بالدفع</th>
                            <th>تاريخ التعهد بالدفع</th>
                            <th>القيمة الكلية</th>
                            <th>سعر الصرف</th>
                            <th>القيمة الكلية بالدولار</th>
                            <th>تاريخ الاحتساب</th>
                            <th>الإنشاء</th>
                            <th>الإعدادات</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($acconted_amounts as $acconted_amount)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$acconted_amount->id}}</td>
                            <td>{{$acconted_amount->payment_pledge_id}}</td>
                            <td>
                                <custom-date date="{{ $acconted_amount->pledge_date }}" />
                            </td>
                            <td>{{number_format($acconted_amount->total,3)}}</td>
                            <td>{{number_format($acconted_amount->exchange_rate,3)}}</td>
                            <td>{{number_format($acconted_amount->total_usd,3)}}</td>
                            <td>
                                <custom-date date="{{ $acconted_amount->account_date }}" />
                            </td>
                            <td>
                                <custom-date date="{{ $acconted_amount->created_at }}" />
                            </td>
                            <td>
                                <div class="btn-group" dir="ltr">
                                    <custom-modal id="delete_branch_{{ $acconted_amount->id }}" type="danger" title="تأكيد حذف القيمة المحتسبة : {{ $acconted_amount->id }}">
                                        <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                        <div slot="body">
                                            <form action="{{ route('acconted_amounts.destroy', ['acconted_amount' => $acconted_amount->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block">حذف</button>
                                            </form>
                                        </div>
                                    </custom-modal>
                                    <a href="{{ route('acconted_amounts.edit', ['acconted_amount' => $acconted_amount->id]) }}" class="btn btn-info mx-1"><i class="fa fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->

@endsection

@section('scripts')
<script src="{{ asset('/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<!-- Buttons examples -->
<script src="{{ asset('/assets/plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/jszip.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/pdfmake.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/vfs_fonts.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.html5.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.print.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.colVis.min.js') }}"></script>
<!-- Responsive examples -->
<script src="{{ asset('/assets/plugins/datatables/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>

<!-- Datatable init js -->
<script src="{{ asset('/assets/pages/datatables.init.js') }}"></script>
@endsection