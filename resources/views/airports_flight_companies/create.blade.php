@extends('layouts.user_app')
@php
    $title = request('is_services') ? 'إضافة شركة خدمية للمطار' : 'إضافة شركات الطيران للمطار';
@endphp
@section('title', $title);
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">المطار</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">{{ $title }}</a></li>
@endsection

@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card p-4">
                <div class="card-body" id="users">

                    <form action="{{ route('airports.add_flight_companies') }}" class="row" method="POST">
                        @csrf
                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>علامة النداء </th>
                                    <th>التصنيف</th>
                                    <th>النوع</th>
                                    <th>العنوان</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($flight_companies as $flightCompany)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="flight_companies[]"
                                                value="{{ $flightCompany->id }}" id="{{ $flightCompany->id }}_"
                                                @if ($airport->flight_companies->contains($flightCompany->id)) checked @endif>
                                        </td>
                                        <td>{{ $flightCompany->name }}</td>
                                        <td>{{ $flightCompany->code }}</td>
                                        <td>{{ $flightCompany->type == 1 ? 'مجدولة' : 'عارضة' }}</td>
                                        <td>{{ $flightCompany->is_services == 1 ? 'شركة خدمية' : 'شركة طيران' }}</td>
                                        <td>{{ $flightCompany->address }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="col-12 mt-1">
                            <input type="hidden" name="is_services" value="{{ request('is_services') }}">
                            <button class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
