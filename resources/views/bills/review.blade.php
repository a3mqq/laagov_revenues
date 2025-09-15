@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', 'فواتير الهبوط قيد المراجعة')
@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">فواتير الهبوط قيد المراجعة</a></li>
@endsection
@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card m-b-30">

                <div class="card-body table-responsive">
                    <form action="{{ route('bills.approves') }}" method="post" id='approves'>
                        @csrf
                        <table class="table table-striped table-bordered  "
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>-</th>
                                    <th>#</th>
                                    <th>الإنشاء</th>
                                    <th>الحالة</th>
                                    <th>إشاري</th>
                                    <th>التاريخ <br />DATE</th>
                                    <th>علامة النداء <br /> REG</th>
                                    <th>الطراز <br /> TYPE </th>
                                    <th>الوصول <br /> A.T.A</th>
                                    <th>الإقلاع <br /> A.T.D </th>
                                    <th>مدة المكوث <br /> P.O.S</th>
                                    <th>تاريخ الإقلاع <br /> D.O.D</th>
                                    <th>ر/ الهبوط <br /> LANDING</th>
                                    <th>م/ خدمات <br /> NAV.S</th>
                                    <th>ر/ الإنتظار <br /> WAITING </th>
                                    <th>ر/ الإيواء <br /> OVERNIGHT </th>
                                    <th>أستعمال المحطة الارضية والجسور والطاقة ورجال الأعمال <br /> Station + SkyWalk +
                                        SkyWalk</th>
                                    <th>ر/ المطافي <br /> CAR BOLWING</th>
                                    <th>ر/ الإرشاد <br /> FOLLOW ME </th>
                                    <th>الإعدادات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bills as $bill)
                                    <tr>
                                        <td><input type="checkbox" name="bills[]" value="{{ $bill->id }}"></td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $bill->created_at }}</td>
                                        <td class="text-center">
                                            <span class="text-primary">
                                                @if ($bill->status_id == 1)
                                                    تحت مراجعة  رئيس القسم بالمطار
                                                @elseif($bill->status_id == 2)
                                                    تحت مراجعة رئيس القسم بالمصلحة  
                                                @elseif($bill->status_id == 3)
                                                    تحت التعديل
                                                @elseif($bill->status_id == 4)
                                                    مكتملة
                                                @endif
                                            </span>
                                        </td>
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->create_date }}</td>
                                        <td>{{ $bill->airplane ? $bill->airplane->registration_id : '' }}</td>
                                        <td>{{ $bill->airplane ? $bill->airplane->airplane_model->name : '' }}</td>
                                        <td>{{ $bill->departure_time }}</td>
                                        <td>{{ $bill->arrival_time }}</td>
                                        <td>{{ $bill->total_hours }}</td>
                                        <td>{{ $bill->arrival_time }}</td>
                                        <td>{{ number_format($bill->landing_fee, 2) }}</td>
                                        <td>{{ number_format($bill->navagation_fee, 2) }}</td>
                                        <td>{{ number_format($bill->waiting_fee, 2) }}</td>
                                        <td>{{ number_format($bill->overnight_fee, 2) }}</td>
                                        <td>{{ number_format($bill->sky_walk_fee + $bill->sky_walk_power_fee + $bill->parking_fee + $bill->vip_parking_fee, 2) }}
                                        </td>
                                        <td>{{ number_format($bill->firefighting_service_fee, 2) }}</td>
                                        <td>{{ number_format($bill->runway_coordination_fee, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        {{ $bills->appends($_GET)->links() }}
                        @if (auth()->user()->mng)
                            <button class="btn btn-primary" onclick="approves()">الموافقة على الفواتير</button>
                        @endif
                        @if (auth()->user()->airport_mng)
                            <button class="btn btn-primary" onclick="approves()">الإحالة الى  المصلحة</button>
                        @endif
                    </form>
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
    <script src="{{ asset('/js/app.js') }}"></script>
    <script>
        function approves() {
            if (confirm('هل انت متأكد من الموافقة ؟') == true) {
                document.getElementById('approves').submit();
            }
        }
    </script>
@endsection
