@extends('layouts.user_app')
@section('title', 'طائرات المطار')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">طائرات المطار</a></li>
@endsection
@section('buttons')
<div class="btn-group" dir="rtl">
    <a href="{{ route('airports.airplanes_index',['print'=>1]) }}" class="btn btn-sm btn-danger"><i class="mdi mdi-printer mx-2"></i>طباعة</a>

    <a href="{{ route('airports.add_airplanes') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
    </a>

</div>
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body table-responsive">
                <table id="airplanes" class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>علامة التسجيل</th>
                            <th>الشركة المصنعة</th>
                            <th>الشركة الطيران</th>
                            <th>الطراز</th>
                            <th>تاريخ الإضافة</th>
                            <th class="no-print">الإعدادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($airport->airplanes as $airplane)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $airplane->registration_id }}</td>
                            <td>{{ $airplane->airplane_manufacturer ? $airplane->airplane_manufacturer->name : '' }}
                            </td>
                            <td>{{ $airplane->flight_company ? $airplane->flight_company->name : '' }} </td>

                            <td>{{ $airplane->airplane_model_id }}</td>
                            <td>
                                <custom-date date="{{ $airplane->created_at }}" />
                            </td>
                            <td>
                                <div class="btn-group" dir="ltr">
                                    <custom-modal id="delete_branch_{{ $airplane->id }}" type="danger" title="تأكيد حذف الطائرة : {{ $airplane->registration_id }}">
                                        <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                        <div slot="body">
                                            <form action="{{ route('airports.airplanes_destroy', ['id' => $airplane->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block">حذف</button>
                                            </form>
                                        </div>
                                    </custom-modal>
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