@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', 'فواتير الهبوط')

@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">فواتير الهبوط</a></li>
@endsection
@if (Auth::user()->airport_id)
    @section('buttons')
        <a href="{{ route('bills.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
        </a>
    @endsection
@endif
@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card">
                <h6 class="card-header">كشف حساب رسوم هبوط ووقوف الطائرات</h6>
                <div class="card-body">
                    <form action="{{ route('bills.statement') }}" class="row" method="GET" target="_blank">
                        <input type="hidden" name="status_id" value="{{request('status_id')}}">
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
                        <div class="col-lg-3 form-group">
                            <label for="flight_company_id">شركة الطيران</label>
                            <select class="form-control select3" onchange="getAirplanesList()" name="flight_company_id"
                                id="flight_company_id">
                                @foreach ($flight_companies as $flightCompany)
                                    <option {{ request('flight_company_id') == $flightCompany->id ? 'selected' : '' }}
                                        value="{{ $flightCompany->id }}">{{ $flightCompany->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 form-group">
                            <label for="airplane_id">الطائرة</label>
                            <select class="form-control" name="airplane_id" id="airplane_id">
                                <option value="">الكــــل</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <custom-input value="{{ request('from_date') }}" name_ar="مـــن تاريخ" type="date"
                                name="from_date" required />
                        </div>
                        <div class="col-lg-3">
                            <custom-input value="{{ request('to_date') }}" name_ar="الـــى تاريخ" type="date"
                                name="to_date" required />
                        </div>

                        <div class="col-12 mt-2">
                            <button class="btn btn-primary btn-sm" type="submit">عرض </button>
                            @if (Route::currentRouteName() == 'bills.statement')
                                <a href="{{ route('bills.index', ['status_id' => 1]) }}" class="btn btn-warning btn-sm">ازالة التصفية</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-body table-responsive">
                    @if (request('status_id') != 4 && !request('in_airport'))
                    <form method="post" id="bills-form">
                    @endif
                    @if (request('in_airport'))
                        <form action="/landing-bills/to-mng" method="POST">
                    @endif
                        @csrf
                        {{-- id="bills_table"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" --}}
                        <table class="table table-striped table-bordered  " id="bills_table">
                            <thead>
                                <tr>
                                    @if ((Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2) || (request('in_airport')))
                                        <th>
                                            <input type="checkbox" name="select_all" id="select_all">
                                        </th>
                                    @endif
                                    <th>#</th>
                                    <th>الإنشاء</th>
                                    <th>الحالة</th>
                                    <th>إسم الشركة</th>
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
                                        <th class="bg-secondary text-light">ملاحظات ادارة المطار</th>
                                        <th class="bg-danger text-light">ملاحظات ادارة المصلحة</th>
                                        <th>طلب تعديل من المصلحة</th>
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
                                        <td class="text-center">
                                            <span class="text-primary">
                                                @if ($bill->status_id == 1)
                                                    تحت مراجعة رئيس القسم بالمطار
                                                @elseif($bill->status_id == 2)
                                                    تحت مراجعة رئيس القسم بالمصلحة 
                                                @elseif($bill->status_id == 3)
                                                    تحت التعديل
                                                @elseif($bill->status_id == 4)
                                                    مكتملة
                                                @endif
                                            </span>
                                        </td>
                                        <td>{{$bill->flight_company ? $bill->flight_company->name : "-"}}</td>
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->create_date }}</td>
                                        <td>{{ $bill->airplane ? $bill->airplane->registration_id : '' }} <br/> @if($bill->rented) <span class="badge badge-danger font-weight-bold">RENTED</span> @endif </td>
                                        <td>{{ $bill->airplane ? $bill->airplane->airplane_model->name : '' }}</td>
                                        <td>{{ $bill->departure_time . "  " .  date('H:i', strtotime($bill->departure_hour . ":" . $bill->departure_minute)) }}</td>
                                        <td>{{ $bill->arrival_time . "  " .  date('H:i', strtotime($bill->arrival_hour . ":" . $bill->arrival_minute)) }}</td>
                                        <td>{{ $bill->total_hours . ":" . $bill->total_minutes }}</td>
                                        <td>{{ $bill->arrival_time }}</td>
                                        <td>{{ number_format($bill->landing_fee, 2) }}</td>
                                        <td>{{ number_format($bill->navagation_fee, 2) }}</td>
                                        <td>{{ number_format($bill->waiting_fee, 2) }}</td>
                                        <td>{{ number_format($bill->overnight_fee, 2) }}</td>
                                        <td>{{ number_format($bill->sky_walk_fee + $bill->sky_walk_power_fee + $bill->parking_fee + $bill->vip_parking_fee, 2) }}
                                        </td>
                                        <td>{{ number_format($bill->firefighting_service_fee, 2) }}</td>
                                        <td>{{ number_format($bill->ground_guidance_service_Fee, 2) }}</td>
                                        
                                            <td>
                                                @if ($bill->airport_mng_notes)
                                                    <custom-modal id="airport_mng_notes_{{$bill->id}}" type="danger" title=" طلب تعديل ">
                                                        <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                                        <div slot="body">
                                                            <p class="text-center">{{$bill->airport_mng_notes}}</p>
                                                        </div>
                                                    </custom-modal>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($bill->mng_notes)
                                                    <custom-modal id="mng_notes_{{$bill->id}}" type="warning" title=" طلب تعديل ">
                                                        <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                                        <div slot="body">
                                                            <p class="text-center">{{$bill->mng_notes}}</p>
                                                        </div>
                                                    </custom-modal>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($bill->change_request_notes)
                                                <custom-modal id="change_request_notes_{{$bill->id}}" type="info" title=" طلب تعديل ">
                                                    <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                                    <div slot="body">
                                                        <p class="text-center">{{$bill->change_request_notes}}</p>
                                                    </div>
                                                </custom-modal>
                                                @endif
                                            </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('bills.show', $bill->id) }} " class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                                @if ((Auth::user()->airport_id && request('status_id') == 3) || request("in_airport"))
                                                    <a href="{{ route('bills.edit', $bill->id) }} " class="btn btn-info"><i class="fa fa-edit"></i></a>
                                                @endif
                                                @if(Auth::user()->airport_id && auth()->user()->airport_mng && request('status_id') == 1 && !request('in_airport'))
                                                <a href="{{ route('bills.edit', $bill->id) }} " class="btn btn-info"><i class="fa fa-edit"></i></a>
                                                @endif
                                                @if ((Auth::user()->airport_id && request('status_id') == 3) || request("in_airport"))
                                                    <custom-modal id="delete_{{$bill->id}}" type="danger" title="حذف الفاتورة">
                                                        <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                                        <div slot="body">
                                                            <div class="form-group">
                                                                <p class="text-center h5">هل انت متأكد من الحذف ؟</p>
                                                                <a href="{{route('landing-bills.destroy', $bill->id)}}" class="btn btn-block btn-danger">حذف</a>
                                                            </div>
                                                        </div>
                                                    </custom-modal>
                                                @endif
                                                @if (Auth::user()->mng && request('status_id') == 4)
                                                <custom-modal id="edit_request_{{$bill->id}}" type="info" title="إنشاء طلب تعديل ">
                                                    <a slot="btn"><i class="fa fa-arrow-up mx-1"></i></a>
                                                    <div slot="body">
                                                        <form action="/landing-bills/{{$bill->id}}/change-request" method="POST">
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
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{$bills->appends($_GET)->links()}}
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
                        @if (request("in_airport"))
                            <button class="btn btn-success">إحالة</button>
                        @endif
                        <input type="hidden" name="is_approve" id="is_approve_input">
                        <input type="hidden" name="is_reject" id="is_reject_input">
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
                $("#bills-form").attr('action', '/bills-handler');
                $("#is_approve_input").val(1);
                $("#is_reject_input").val(0);
                $('#bills-form').submit();
            })

            $("#reject-bills").click(function() {
                $("#bills-form").attr('action', '/bills-handler');
                $("#is_approve_input").val(0);
                $("#is_reject_input").val(1);
                $('#bills-form').submit();
            })
        });
    </script>
@endsection
