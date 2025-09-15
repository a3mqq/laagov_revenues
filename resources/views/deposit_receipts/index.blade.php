@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', 'إيصالات الإيداع')

@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">إيصالات الإيداع </a></li>
@endsection
@if (Auth::user()->airport_id)
    @section('buttons')
        <a href="{{ route('payment_pledges.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
        </a>
    @endsection
@endif
@section('content')
    <div class="row" dir="rtl">
        {{-- <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('payment_pledges.statement') }}" class="row" method="GET" target="_blank">
                        <input type="hidden" name="landscape" value="1">
                        @if (Auth::user()->mng)
                            <div class="col-lg-3 form-group">
                                <label for="airport_id">المطار</label>
                                <select class="form-control select3" name="airport_id" id="airport_id">
                                    @foreach ($airports as $airport)
                                        <option {{ request('airport_id') == $airport->id ? 'selected' : '' }}
                                            value="{{ $airport->id }}">{{ $airport->name }} - {{ $airport->code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-lg-3">
                            <custom-input value="{{ request('from_date') }}" name_ar="مـــن تاريخ" type="date"
                                name="from_date" required />
                        </div>
                        <div class="col-lg-3">
                            <custom-input value="{{ request('to_date') }}" name_ar="الـــى تاريخ" type="date"
                                name="to_date" required />
                        </div>

                        <div class="col-12 mt-2">
                            <input type="hidden" name="status_id" value="{{request('status_id')}}">
                            <button class="btn btn-primary btn-sm" type="submit">عرض </button>
                            @if (Route::currentRouteName() == 'payment_pledges.statement')
                                <a href="{{ route('payment_pledges.index', ['status_id' => 1]) }}" class="btn btn-warning btn-sm">ازالة التصفية</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-body table-responsive">
                    @if (request('status_id') != 4 && !request('in_airport') && !Route::currentRouteName() == 'deposit_receipts.index')
                    <form method="post" id="bills-form">
                    @endif
                    @if (request('in_airport'))
                        <form action="/landing-bills/to-mng" method="POST">
                    @endif
                        @csrf
                        <table class="table table-striped table-bordered  " id="bills_table"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    @if ((Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2) || (request('in_airport')))
                                        <th>
                                            <input type="checkbox" name="select_all" id="select_all">
                                        </th>
                                    @endif
                                    <th>#</th>
                                    <th>الإنشاء</th>
                                    <th>إسم الشركة</th>
                                    <th>إشاري</th>
                                    <th>التاريخ <br />DATE</th>
                                    <th>علامة النداء <br /> REG</th>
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
                                    <th>ملاحظات المصلحة</th>
                                    <th>الإعدادات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bills as $bill)
                                    <tr @if ($bill->change_request_notes)
                                        class="bg-light-warning"
                                    @endif>
                                    @if ((Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2) || (request('in_airport')))
                                        <td><input type="checkbox" name="bills[]" value="{{ $bill->id }}" class="bill_check"
                                                id=""></td>
                                    @endif
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $bill->created_at }}</td>
                                        <td>{{$bill->flight_company_name}}</td>
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->create_date }}</td>
                                        <td>{{ $bill->flight_company_code }}</td>
                                        <td>{{ $bill->departure_time . "  " .  date('H:i', strtotime($bill->departure_hour . ":" . $bill->departure_minute)) }}</td>
                                        <td>{{ $bill->arrival_time . "  " .  date('H:i', strtotime($bill->arrival_hour . ":" . $bill->arrival_minute)) }}</td>
                                        <td>{{ $bill->total_hours }}</td>
                                        <td>{{ $bill->arrival_time }}</td>
                                        <td>{{ number_format($bill->landing_fee, 2) }}</td>
                                        <td>{{ number_format($bill->navagation_fee, 2) }}</td>
                                        <td>{{ number_format($bill->waiting_fee, 2) }}</td>
                                        <td>{{ number_format($bill->overnight_fee, 2) }}</td>
                                        <td>{{ number_format($bill->sky_walk_fee + $bill->sky_walk_power_fee + $bill->parking_fee + $bill->vip_parking_fee, 2) }}
                                        </td>
                                        <td>{{ number_format($bill->firefighting_service_fee, 2) }}</td>
                                        <td>{{ number_format($bill->ground_guidance_service_Fee, 2) }}</td>
                                        <td>{{$bill->airport_mng_notes??'-'}}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('deposit_receipts.show', $bill->id) }} " class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                                @if (Auth::user()->airport_id && $bill->status_id == 3 )
                                                <a href="/deposit-receipts/{{$bill->id}}/edit" class="btn btn-info"><i class="fa fa-edit"></i></a>
                                                <a href="{{url('/deposit-receipts/del?id='.$bill->id)}}"  onclick="return confirm('هل أنت متأكد من الحذف؟')" class="btn btn-danger"><i class="fa fa-trash"></i></a>                                                
                                                @endif
                                                


                                                @if (!auth()->user()->airport_id && $bill->status_id != 3)
                                                    <!-- Modal -->
                                                    <custom-modal id="edit_request_{{$bill->id}}" type="info" title="إنشاء طلب تعديل ">
                                                        <a slot="btn"><i class="fa fa-arrow-up mx-1"></i></a>
                                                        <div slot="body">
                                                            <form action="{{route('deposit-receipts.change-request', $bill->id)}}" method="POST">
                                                                @csrf
                                                                @method('POST')
                                                                <div class="form-group">
                                                                    <label for="">يرجى كتابة سبب التعديل</label>
                                                                    <textarea name="notes" id="" cols="30" rows="10" class="form-control"></textarea>
                                                                </div>
                                                                <div class="form-group">
                                                                    <button class="btn btn-block btn-info">إرسال الطلب</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </custom-modal>
                                                @endif

                                                <a href="/deposit-receipts/print/{{$bill->id}}" class="btn btn-secondary"><i class="fa fa-print"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                @if ((Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2))
                                <button type="button" class="btn btn-success"  data-target="#approve_bills" data-toggle="modal">الموافقة على الفواتير</button>
                                <button type="button" class="btn btn-danger" data-target="#reject_bills" data-toggle="modal"> رفض الفواتير </button>

                                <custom-modal id="approve_bills"  title="تأكيد  الموافقة على الفواتير">
                                    <div slot="body">
                                        <p class="text-center font-weight-bold">سيتم الموافقة على الفواتير المحددة</p>
                                        <button type="button" class="btn btn-success btn-block" id="approve-bills" >الموافقة</button>
                                    </div>
                                </custom-modal>
                                <custom-modal id="reject_bills"  title="تأكيد  الرفض على الفواتير">
                                    <div slot="body">
                                        <label for="">يرجى توضيح سبب الرفض</label>
                                        <textarea name="notes"  cols="30" rows="10" class="form-control"></textarea>
                                        <button type="button" class="btn btn-danger btn-block" id="reject-bills" >رفض</button>
                                    </div>
                                </custom-modal>
                                @endif
                            </div>
                        </div>
                        <input type="hidden" name="is_approve" id="is_approve_input">
                        <input type="hidden" name="is_reject" id="is_reject_input">
                        @if (request("in_airport"))
                            <button class="btn btn-success">إحالة</button>
                        @endif

                    @if (request("status_id") != 4)
                        </form>
                    @endif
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
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <script>
        function getAirplanesList() {
            let flightCompanyId = document.getElementById('flight_company_id').value;
            axios.get(`/api/companies/${flightCompanyId}/airplanes`).then(res => {
                $(function() {
                    $("#airplane_id").html(`<option value="">الكل</option>`);
                    $(res.data.data).each((index, airplane) => {
                        $("#airplane_id").append(
                            `<option value="${airplane.id}">${airplane.registration_id}</option>`
                        );
                    })
                });
            });
        };

        getAirplanesList();
    </script>
    <script>
        $(function() {
            $("#select_all").change(function() {
                if($(this).is(':checked')) {
                    $("#bills_table tbody").find('.bill_check').attr('checked', true)
                } else {
                    $("#bills_table tbody").find('.bill_check').attr('checked', false);
                }
            });


            $("#approve-bills").click(function() {
                $("#bills-form").attr('action', '/payment-pledges-handler');
                $("#is_approve_input").val(1);
                $("#is_reject_input").val(0);
                $('#bills-form').submit();
            })

            $("#reject-bills").click(function() {
                $("#bills-form").attr('action', '/payment-pledges-handler');
                $("#is_approve_input").val(0);
                $("#is_reject_input").val(1);
                $('#bills-form').submit();
            })
        });
    </script>
@endsection
