@extends('layouts.app')
@section('title', 'إنشاء قائمة حساب')
@section('styles')
    <!-- DataTables -->
    <link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">إنشاء قائمة حساب</a></li>
@endsection
@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card">
                @if ($bills->count() &&
                    auth()->user()->mng &&
                    (request('flight_company_id') == null &&
                        request('airport_id') == null &&
                        request('from_date') == null &&
                        request('to_date') == null) &&
                        request('airplane_id') == null)
                    <div class="alert alert-info border text-center py-1" role="alert">
                        <div class="text-center text-primary" style="font-weight:bold">يجب تصفية النتائح لإنشاء قائمة الحساب
                        </div>
                    </div>
                @endif
                <h6 class="card-header">البحث عن فواتير مكتملة</h6>
                <div class="card-body">
                    <form action="{{ route('bills.create_invoice') }}" class="row" method="GET">
                        <div class="col form-group">
                            <label for="airport_id">المطار</label>
                            <select class="form-control select3" name="airport_id" id="airport_id">
                                @foreach ($airports as $airport)
                                    <option {{ request('airport_id') == $airport->id ? 'selected' : '' }}
                                        value="{{ $airport->id }}">{{ $airport->name }} - {{ $airport->code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col form-group">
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
                        <div class="col form-group">
                            <label for="flight_company_id">الطائرة </label>
                            <select class="form-control select3" id="airplane_id" name="airplane_id">
                            </select>
                        </div>
                        <div class="col">
                            <custom-input value="{{ request('from_date') }}" name_ar="مـــن تاريخ" type="date"
                                name="from_date" required />
                        </div>
                        <div class="col">
                            <custom-input value="{{ request('to_date') }}" name_ar="الـــى تاريخ" type="date"
                                name="to_date" required />
                                <input type="hidden" name="invoice_id" value="{{request('invoice_id')}}">
                        </div>
                        <input type="hidden" name="type" value="{{request('type')}}">
                        <div class="col-12 mt-2">
                            <button class="btn btn-primary btn-sm" type="submit">تصفية</button>
                            <a href="{{ route('bills.create_invoice') }}" class="btn btn-warning btn-sm">ازالة التصفية</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-body table-responsive">
                    <form action="{{ route('invoices.store') }}" method="POST">
                        @csrf
                        <table class="table table-striped table-bordered  " id="bills_table"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    @if ($bills->count() &&
                                        auth()->user()->mng &&
                                        (request('flight_company_id') !== null &&
                                            request('airport_id') !== null &&
                                            request('from_date') !== null &&
                                            request('to_date') !== null))
                                        @if (Auth::user()->mng)
                                            <th>تحديد الكل <input id="checkAll" type="checkbox" value=""></th>
                                        @endif
                                    @endif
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
                                    <th>الفاتورة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bills as $bill)
                                    <tr>
                                        @if ($bills->count() &&
                                            auth()->user()->mng &&
                                            (request('flight_company_id') !== null &&
                                                request('airport_id') !== null &&
                                                request('from_date') !== null &&
                                                request('to_date') !== null))
                                            <td>
                                                @if (!request('invoice_id'))
                                                    @if (Auth::user()->mng && !$bill->invoice_id && $bill->status_id == 4)
                                                        <input type="checkbox" name="bills[]" value="{{ $bill->id }}">
                                                    @endif
                                                    @else
                                                    @if (Auth::user()->mng && $bill->status_id == 4)
                                                        <input type="checkbox" {{$bill->invoice_id == request('invoice_id') ? "checked" : ""}} name="bills[]" value="{{ $bill->id }}">
                                                    @endif
                                                @endif
                                            </td>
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
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->create_date }}</td>
                                        @if ($bill->type == "payment")
                                            <td>{{ $bill->airplane_model_name }}</td>
                                            <td>{{$bill->airplane_name}}</td>
                                            @else 
                                            <td>{{ $bill->airplane ? $bill->airplane->registration_id : '' }}</td>
                                            <td>{{ $bill->airplane ? $bill->airplane->airplane_model->name : '' }}</td>
                                        @endif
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
                                        <td>
                                            {{ $bill->invoice->id ?? null }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        @if ($bills->count() &&
                            auth()->user()->mng &&
                            (request('flight_company_id') > 0 &&
                                request('airport_id') > 0 &&
                                request('from_date') > '1970-01-01' &&
                                request('to_date') > '1970-01-02'))
                            <div class="row w-50">
                                <div class="col-md-5">
                                    <input type="hidden" name="flight_company_id"
                                        value="{{ request('flight_company_id') }}">
                                    <input type="hidden" name="airport_id" value="{{ request('airport_id') }}">
                                    <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                                    <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                                    <input type="hidden" name="invoice_id" value="{{ request('invoice_id') }}">
                                    <input type="hidden" name="type" value="{{request('type') == 'bill' ? 1 : 2}}">
                                    @if (request('invoice_id'))
                                        <button class="btn btn-secondary btn-sm btn-block" type="submit"
                                            onClick='return formSubmit()'>تعديل 
                                            فاتورة</button>
                                        @else
                                        <button class="btn btn-secondary btn-sm btn-block" type="submit"
                                        onClick='return formSubmit()'>إنشاء
                                        فاتورة</button>
                                    @endif
                                </div>
                            </div>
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
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script>
        function formSubmit() {
            var yourArray = $("input:checkbox[type=checkbox]:checked").map(function() {
                return $(this).val()
            }).get();

            var agree = confirm(`هل متاكد من اختيار الفواتير \n${yourArray.join("\n")}`);
            if (agree)
                return true;
            else
                return false;
        }
    </script>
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
        $(document).ready(function() {
            $("#checkAll").click(function() {
                $('input:checkbox').not(this).prop('checked', this.checked);
            });
        });
    </script>
@endsection
