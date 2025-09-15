@extends('layouts.user_app')
@php
    $title = request('is_services') ? 'الشركات الخدمية العاملة في المطار' : 'شركات الطيران العاملة في المطار';
@endphp
@section('title', $title)

@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">{{ $title }}</a></li>
@endsection
@section('buttons')
    <div class="btn-group" dir="rtl">
        <a href="{{ route('airports.flight_companies_index', ['print' => 1]) }}" class="btn btn-sm btn-danger"><i
                class="mdi mdi-printer mx-2"></i>طباعة</a>
        <a href="{{ route('airports.add_flight_companies_show') }}" class="btn btn-sm btn-success"><i
                class="mdi mdi-plus mx-2"></i>أضف جديد</a>
    </div>
@endsection
@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-body table-responsive">
                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">الشركة</th>
                                <th class="text-center">علامة النداء</th>
                                <th class="text-center">التصنيف</th>
                                <th class="text-center">العنوان</th>
                                <th class="text-center">النوع</th>
                                <th class="text-center">الإعدادات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($airport->flight_companies as $flightCompany)
                                <tr>
                                    <td class="text-center">{{ $loop->index + 1 }}</td>
                                    <td class="text-center">{{ $flightCompany->name }}</td>
                                    <td class="text-center">{{$flightCompany->code}}</td>
                                    <td class="text-center">{{ $flightCompany->type == 1 ? 'مجدولة' : 'عارضة' }}</td>
                                    <td class="text-center">{{ $flightCompany->address }}</td>
                                    <td class="text-center">{{ $flightCompany->is_services ? 'شركة خدمية' : 'شركة طيران' }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" dir="ltr">
                                            <custom-modal id="delete_branch_{{ $flightCompany->id }}" type="danger"
                                                title="تأكيد الشركة : {{ $flightCompany->name }}">
                                                <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                                <div slot="body">
                                                    <form
                                                        action="{{ route('airports.flight_companies_destroy', ['id' => $flightCompany->id]) }}"
                                                        method="POST">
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
