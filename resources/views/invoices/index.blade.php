@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')
@section('title', 'الفواتير')

@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">الفواتير</a></li>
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
                                <th>#</th>
                                <th>الاشاري</th>
                                <th>الشركة</th>
                                <th>المطار</th>
                                <th>من</th>
                                <th>الي</th>
                                <th>النوع</th>
                                <th>الانشاء</th>
                                <th>الطباعة</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $invoice->id }}</td>
                                    <td>{{ $invoice->flightCompany->name }}</td>
                                    <td>{{ $invoice->airport->name }}</td>
                                    <td>
                                        {{ date('Y-m-d', strtotime($invoice->from_date)) }}
                                    </td>
                                    <td>
                                        {{ date('Y-m-d', strtotime($invoice->to_date)) }}
                                    </td>
                                    <td>
                                        @if ($invoice->type == 1)
                                            هبوط
                                        @else
                                            إقلاع
                                        @endif
                                    </td>
                                    <td>
                                        <custom-date date="{{ $invoice->created_at }}" />
                                    </td>
                                    <td>

                                        <div class="col-12"><a class="btn btn-primary btn-block" target="_blank"
                                                href="{{ route('invoices.short_invoice', ['invoice' => $invoice->id]) }}">الفاتورة
                                                المختصرة</a></div>
                                        <div class="col-12 mt-1"><a class="btn btn-primary btn-block" target="_blank"
                                                href="{{ route('invoices.detailed_invoice', ['invoice' => $invoice->id, 'landscape' => 1]) }}">الفاتورة
                                                التفصلية</a></div>
                                    </td>
                                    <td>
                                        @if(!Auth::user()->airport_id)
                                            <a class="btn btn-info" target="_blank"
                                            href="/landing-bills/{{$invoice->id}}/edit-invoices?type={{(int)request('type') == 1 ? "bill" : "payment"}}">
                                            <i class="fa fa-edit"></i></a>
                                            <custom-modal id="delete_{{ $invoice->id }}" type="danger" title="حذف فاتورة: {{ $invoice->id }}">
                                                <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                                <div slot="body">
                                                    <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-block">حذف</button>
                                                    </form>
                                                </div>
                                            </custom-modal>
                                        @endif

                                        @if (!$invoice->approve && !Auth::user()->airport_id)
                                        <custom-modal id="check_{{ $invoice->id }}" type="success" title=" اعتماد الفاتورة : {{ $invoice->id }}">
                                            <a slot="btn"><i class="fa fa-check mx-1"></i></a>
                                            <div slot="body">
                                                <a href="/landing-bills/{{$invoice->id}}/approve" class="btn btn-success btn-block">اعتماد</a>
                                            </div>
                                        </custom-modal>
                                        @endif
                                        @if ($invoice->approve)
                                        <p class="text-center text-success">تم اعتماد الفاتورة <br> {{date('Y-m-d H:i', strtotime($invoice->approve_at))}} </p>
                                        @endif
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
