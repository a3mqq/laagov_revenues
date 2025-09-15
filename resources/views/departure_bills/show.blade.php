@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', 'ضرائب مغادرة الركاب')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">ضرائب مغادرة الركاب</a></li>
@endsection
@if(!Auth::user()->mng && !Auth::user()->airport_mng)
@section('buttons')
<a href="{{ route('departure-bills.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
</a>
@endsection
@endif
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body table-responsive">
                <table class="table table-striped table-bordered  " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th> النوع </th>
                            <th> العدد </th>
                            <th>  الفرد </th>
                            <th>  اجمالي الفرد </th>
                            <th>   الامن </th>
                            <th>   اجمالي الامن </th>
                            <th>   الإجمالي </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bill->elements as $element)
                            <tr>
                                <td>{{$loop->index + 1}}</td>
                                <td>{{$element->cost->name}}</td>
                                <td>{{$element->qty}}</td>
                                <td>{{$element->person}} د.ل</td>
                                <td>{{$element->total_person}} د.ل</td>
                                <td>{{$element->security}} د.ل</td>
                                <td>{{$element->total_security}} د.ل</td>
                                <td>{{$element->total}} د.ل</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="/departure-bills/{{$bill->id}}/print" class="btn btn-secondary"><i class="fa fa-print"></i> طباعة</a>
                <br>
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