@extends(Auth::user()->permission == "airport_mng" ? 'layouts.app' : 'layouts.user_app')

@section('title', ' ايصالات الايداع ')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);"> إيصالات الايداع  </a></li>
@endsection
@if(auth()->user()->permission == "airport_user")
    @section('buttons')
    <a href="{{ route('payment_pledges.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
    </a>
    @endsection
@endif
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card rounded">
            <div class="card-header bg-primary text-light">
                معلومات الايصال
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    @if ($payment->type == "deposit")
                        <tbody>
                            <th class="bg-light text-primary">تاريخ الايصال  </th>
                            <th>{{$payment->create_date}}</th>
                        </tbody>
                        @else
                        <tbody>
                            <th class="bg-light text-primary">تاريخ قائمة الحساب</th>
                            <th>{{$payment->create_date}}</th>
    
                            <th class="bg-light text-primary">تاريخ التعهد </th>
                            <th>{{$payment->pledge_date}}</th>
                        </tbody>
                    @endif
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
                            <th class="bg-light text-primary">المطار</th>
                            <th>{{$payment->airport ? $payment->airport->name : ''}}</th>
                            <th class="bg-light text-primary"> شركة الطيران</th>
                            @if ($payment->type == "payment")
                                <th>{{$payment->flight_company ? $payment->flight_company->name : ''}}</th>
                                @else
                                <th>{{$payment->flight_company_name}}</th>
                            @endif
                            <th class="bg-light text-primary"> رقم الرحلة</th>
                            <th>{{$payment->journey_number ?? '-'}}</th>
                            <th class="bg-light text-primary"> رقم الايداع</th>
                            <th>{{$payment->deposit_number ?? '-'}}</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> تاريخ الاقلاع </th>
                            <th>{{ $payment->arrival_time }}</th>

                            <th class="bg-light text-primary">ساعة الاقلاع</th>
                            <th>{{date('H:i', strtotime($payment->arrival_minute . ":" . $payment->arrival_hour))}}</th>
                            <th class="bg-light text-primary"> تاريخ الوصول </th>
                            <th>{{ $payment->departure_time }}</th>
                            <th class="bg-light text-primary">ساعة الوصول</th>
                            <th>{{date('H:i', strtotime($payment->departure_minute . ":" . $payment->departure_hour))}}</th>
                        </tr>
                        
                        <tr>
                            <th class="bg-light text-primary"> اسم الطائرة</th>
                            <th>{{$payment->airplane_name}}</th>

                            <th class="bg-light text-primary"> طراز الطائرة</th>
                            <th>{{$payment->airplane_model_name}}</th>

                            <th class="bg-light text-primary"> وزن الطائرة</th>
                            <th  colspan="5">{{$payment->airplane_model_weight}} KG</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> تاريخ الانشاء </th>
                            <th>{{date('Y-m-d', strtotime($payment->created_at)) }}</th>

                            <th class="bg-light text-primary"> الحالة </th>
                            <th colspan="5">{{$payment->status->name}}</th>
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
                            <th>{{$payment->landing_fee ?? '-'}}</th>

                            <th class="bg-light text-primary">خدمات ملاحية</th>
                            <th>{{$payment->navagation_fee ?? ''}}</th>

                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> أستخدام الأضواء نهاراً</th>
                            <th>{{$payment->day_light_fee ?? '-'}}</th>

                            <th class="bg-light text-primary"> أستخدام الجسور الهوائية </th>
                            <th>{{$payment->skyWalkFee_fee ?? '-'}}</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> أستخدام جهاز الطاقة بالجسر </th>
                            <th>{{$payment->sky_walk_power_fee ?? '-'}}</th>

                            <th class="bg-light text-primary"> رسوم إستعمال المحطة </th>
                            <th>{{$payment->parking_fee}}</th>


                            <th class="bg-light text-primary"> رسوم موقف رجال أعمال </th>
                            <th>{{$payment->vip_parking_fee}}</th>

                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> رسوم الانتظار </th>
                            <th>{{$payment->waiting_fee}}</th>

                            <th class="bg-light text-primary"> رسوم الإيواء </th>
                            <th>{{$payment->overnight_fee}}</th>

                            <th class="bg-light text-primary"> عدد سيارات الإطفاء </th>
                            <th>{{$payment->cars_count ?? '-'}}</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> رسوم الإيواء </th>
                            <th>{{$payment->firefighting_service_fee}}</th>

                            <th class="bg-light text-primary"> خدمة الإرشاد الأرضي </th>
                            <th>{{$payment->ground_guidance_service_fee ?? '-'}}</th>

                            <th class="bg-light text-primary"> الدمغة</th>
                            <th>{{$payment->stamp_fee ?? '-'}}</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> تخفيض</th>
                            <th>{{$payment->discount ?? '-'}}</th>

                            <th colspan="2" class="bg-light text-primary"> سعر الصرف</th>
                            <th colspan="2">{{$payment->usdExchange ?? '-'}}</th>
                        </tr>
                        <tr>
                            <th class="bg-light text-primary"> الإجمالي</th>
                            <th>{{$payment->total ?? '-'}} د.ل</th>

                            <th class="bg-light text-primary"> الإجمالي النهائي</th>
                            <th>{{$payment->full_total ?? '-'}} د.ل</th>

                            <th class="bg-light text-primary"> الإجمالي بالدولار</th>
                            <th>{{$payment->usd_total ?? '-'}} $ </th>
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