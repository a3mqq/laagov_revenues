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
@if (!Auth::user()->mng && !Auth::user()->airport_mng)
    @section('buttons')
        <a href="{{ route('bills.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
        </a>
    @endsection
@endif
@section('content')
    <div class="row" dir="rtl">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="btn-group">
                            @if ((Auth::user()->airport_id && $landingBill->status_id == 3) || $landingBill->to_mng == 0 )
                                <a href="{{ route('bills.edit', $landingBill->id) }} " class="btn btn-info"><i class="fa fa-edit"></i></a>
                            @endif
                            @if(Auth::user()->airport_id && auth()->user()->airport_mng && $landingBill->status_id == 1 && $landingBill->to_mng == 1)
                            <a href="{{ route('bills.edit', $landingBill->id) }} " class="btn btn-info"><i class="fa fa-edit"></i></a>
                            @endif
                            @if ((Auth::user()->airport_id && $landingBill->status_id == 3) || $landingBill->to_mng == 0 )
                                <custom-modal id="delete_{{$landingBill->id}}" type="danger" title="حذف الفاتورة">
                                    <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                    <div slot="body">
                                        <div class="form-group">
                                            <p class="text-center h5">هل انت متأكد من الحذف ؟</p>
                                            <a href="{{route('landing-bills.destroy', $landingBill->id)}}" class="btn btn-block btn-danger">حذف</a>
                                        </div>
                                    </div>
                                </custom-modal>
                            @endif
                            @if (Auth::user()->mng && $landingBill->status_id == 4)
                            <custom-modal id="edit_request_{{$landingBill->id}}" type="info" title="إنشاء طلب تعديل ">
                                <a slot="btn"><i class="fa fa-arrow-up mx-1"></i></a>
                                <div slot="body">
                                    <form action="/landing-bills/{{$landingBill->id}}/change-request" method="POST">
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
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <h6 class=" p-2  rounded bg-light text-dark font-weight-bold text-left">كشف حساب رسوم هبوط ووقوف الطائرات رقم
                {{ $landingBill->id }} </h6>
            <div class="card rounded">
                <div class="card-header bg-primary text-light">
                    بيانات قائمة الحساب
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <th class="bg-light text-primary">تاريخ قائمة الحساب</th>
                            <th>{{ $landingBill->create_date }}</th>
                            <th class="bg-light text-primary">المطار</th>
                            <th>{{ $landingBill->airport ? $landingBill->airport->name : '' }}</th>
                            <th class="bg-light text-primary">رقم الفاتورة</th>
                            <th>{{ $landingBill->id }}</th>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card rounded">
                <div class="card-header bg-primary text-light">
                    بيانات الرحلة
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th class="bg-light text-primary">رقم تسجيل الطائرة</th>
                                <th>{{ $landingBill->airplane ? $landingBill->airplane->registration_id : '' }} <br> @if($landingBill->rented) <span class="badge badge-danger font-weight-bold">RENTED</span> @endif  </th>

                                <th class="bg-light text-primary"> شركة الطيران</th>
                                <th colspan="5">{{ $landingBill->flight_company ? $landingBill->flight_company->name : '' }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> رقم الرحلة</th>
                                <th>{{ $landingBill->journey_number ?? '-' }}</th>

                                <th class="bg-light text-primary"> رقم الايداع</th>
                                <th>{{ $landingBill->deposit_number ?? '-' }}</th>

                                <th class="bg-light text-primary"> الوجهة </th>
                                <th  colspan="5">{{ $landingBill->destination }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> علامة النداء</th>
                                <th>{{ $landingBill->call_sign ?? '-' }}</th>

                                <th class="bg-light text-primary"> الغرض من الرحلة</th>
                                <th>{{ $landingBill->purpose }}</th>


                                <th class="bg-light text-primary"> نقطة الاقلاع </th>
                                <th  colspan="5">{{ $landingBill->departure_point }}</th>

                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> تاريخ الاقلاع </th>
                                <th>{{ $landingBill->arrival_time }}</th>

                                <th class="bg-light text-primary">ساعة الاقلاع</th>
                                <th>{{date('H:i', strtotime($landingBill->arrival_hour . ":" . $landingBill->arrival_minute))}}</th>
                                <th class="bg-light text-primary"> تاريخ الوصول </th>
                                <th>{{ $landingBill->departure_time }}</th>
                                <th class="bg-light text-primary">ساعة الوصول</th>
                                <th>{{date('H:i', strtotime($landingBill->departure_hour . ":" . $landingBill->departure_minute))}}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> تاريخ الانشاء </th>
                                <th>{{ date('Y-m-d', strtotime($landingBill->created_at)) }}</th>

                                <th class="bg-light text-primary"> الحالة </th>
                                <th colspan="5">{{ $landingBill->status->name }}</th>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card rounded">
                <div class="card-header bg-primary text-light">
                    إحتساب القيمة
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th class="bg-light text-primary">رسوم الهبوط</th>
                                <th>{{ $landingBill->landing_fee ?? '-' }}</th>

                                <th class="bg-light text-primary">خدمات ملاحية</th>
                                <th>{{ $landingBill->navagation_fee ?? '' }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> أستخدام الأضواء نهاراً</th>
                                <th>{{ $landingBill->day_light_fee ?? '-' }}</th>

                                <th class="bg-light text-primary"> أستخدام الجسور الهوائية </th>
                                <th>{{ $landingBill->skyWalkFee_fee ?? '-' }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> أستخدام جهاز الطاقة بالجسر </th>
                                <th>{{ $landingBill->sky_walk_power_fee ?? '-' }}</th>

                                <th class="bg-light text-primary"> رسوم إستعمال المحطة </th>
                                <th>{{ $landingBill->parking_fee }}</th>


                                <th class="bg-light text-primary"> رسوم موقف رجال أعمال </th>
                                <th>{{ $landingBill->vip_parking_fee }}</th>

                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> رسوم الانتظار </th>
                                <th>{{ $landingBill->waiting_fee }}</th>

                                <th class="bg-light text-primary"> رسوم الإيواء </th>
                                <th>{{ $landingBill->overnight_fee }}</th>

                                <th class="bg-light text-primary"> عدد سيارات الإطفاء </th>
                                <th>{{ $landingBill->cars_count ?? '-' }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> مدة المكوث  </th>
                                <td>{{ $landingBill->total_hours . ":" . $landingBill->total_minutes }}</td>

                                <th class="bg-light text-primary"> خدمة الإرشاد الأرضي </th>
                                <th>{{ $landingBill->ground_guidance_service_Fee ? $landingBill->ground_guidance_service_Fee : '-' }}
                                </th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> تخفيض</th>
                                <th>{{ $landingBill->discount ?? '-' }}</th>

                                <th  class="bg-light text-primary"> سعر الصرف</th>
                                <th >{{ $landingBill->usdExchange ?? '-' }}</th>
                            </tr>
                            <tr>
                                <th class="bg-light text-primary"> الإجمالي</th>
                                <th>{{ $landingBill->total ?? '-' }} د.ل</th>

                                <th class="bg-light text-primary"> الإجمالي بالدولار</th>
                                <th>{{ $landingBill->usd_total ?? '-' }} $ </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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
