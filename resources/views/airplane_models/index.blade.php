@extends('layouts.app')
@section('title', 'طراز الطائرات')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">طراز الطائرات</a></li>
@endsection
@section('buttons')
<a href="{{ route('airplane_models.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
</a>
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
                            <th>اسم الطراز</th>
                            <th>النوع</th>
                            <th>الشركة المصنعة</th>
                            <th>الوزن</th>
                            <th>الإنشاء</th>
                            <th>الإعدادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($airplane_models as $airplane_model)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $airplane_model->id }}</td>
                            <td>{{ $airplane_model->name }}</td>
                            <td>{{ $airplane_model->model_type ? $airplane_model->model_type->name : '' }}</td>
                            <td>{{ $airplane_model->airplane_manufacturer ? $airplane_model->airplane_manufacturer->name : '' }}</td>
                            <td>{{ $airplane_model->weight }} طن</td>
                            <td>
                                <custom-date date="{{ $airplane_model->created_at }}" />
                            </td>
                            <td>
                                <div class="btn-group" dir="ltr">
                                    <custom-modal id="delete_branch_{{ $airplane_model->id }}" type="danger" title="تأكيد حذف نموذج الطائرة : {{ $airplane_model->name }}">
                                        <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                        <div slot="body">
                                            <form action="{{ route('airplane_models.destroy', ['airplane_model' => $airplane_model->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block">حذف</button>
                                            </form>
                                        </div>
                                    </custom-modal>
                                    <a href="{{ route('airplane_models.edit', ['airplane_model' => $airplane_model->id]) }}" class="btn btn-info mx-1"><i class="fa fa-edit"></i></a>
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