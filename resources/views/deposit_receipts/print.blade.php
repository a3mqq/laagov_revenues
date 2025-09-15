@extends('layouts.a4')
@section('title', 'طباعة ايصلات الدفع')
@section('content')
    <h4 class="title text-center font-weight-bold mb-3" style="font-weight: bold">إيصال دفع رقم #{{$payment->id}}</h4>
    <div class="configs">
        <div class="row">
            <div class="col-print-6" style="text-align: right !important">
                <p class="mb-3">المعد : ...........{{ auth()->user()->name }}...........</p>
            </div>
            <div class="col-print-6" style="text-align: left !important">
                <p class="mb-3">التاريخ : ...............{{ date('Y-m-d', time()) }}......................</p>
            </div>
        </div>
    </div>
    <table class="printable-table table">
        <tbody>
            <th style="background:#ddd" class=" font-weight-bold">تاريخ الايصال </th>
            <th>{{$payment->create_date}}</th>
        </tbody>
    </table>
    <table class="printable-table table table-bordered">
        <tbody>
            <tr>
                <th colspan="2" style="background:#ddd" class=" font-weight-bold">المطار</th>
                <th>{{$payment->airport ? $payment->airport->name : ''}}</th>
                <th colspan="2" style="background:#ddd" class=" font-weight-bold"> شركة الطيران</th>
                <th>{{$payment->flight_company_name}}</th>
            </tr>
            <tr>
                <th  colspan="2" style="background:#ddd" class=" font-weight-bold"> تاريخ الاقلاع </th>
                <th colspan="2" >{{ $payment->arrival_time }} {{date('H:i', strtotime($payment->arrival_minute . ":" . $payment->arrival_hour))}}</th>
                <th style="background:#ddd" class=" font-weight-bold"> تاريخ الوصول </th>
                <th>{{date('H:i', strtotime($payment->departure_minute . ":" . $payment->departure_hour))}} {{ $payment->departure_time }} </th>
            </tr>
            <tr>
                <th colspan="2" style="background:#ddd" class=" font-weight-bold"> رقم الايداع</th>
                <th colspan="4">{{$payment->deposit_number ?? '-'}}</th>
            </tr>
            <tr>
                <tr>
                    <th colspan="2" style="background:#ddd" class=" font-weight-bold"> اسم الطائرة</th>
                    <th colspan="4">{{$payment->airplane_name}}</th>
                </tr>

                <tr>
                    <th colspan="2" style="background:#ddd" class=" font-weight-bold"> طراز الطائرة</th>
                    <th colspan="4">{{$payment->airplane_model_name}}</th>
                </tr>

                <tr>
                    <th style="background:#ddd" class=" font-weight-bold"> وزن الطائرة</th>
                    <th  colspan="5">{{$payment->airplane_model_weight}} KG</th>
                </tr>
            </tr>
        </tbody>
    </table>
    <table class="printable-table  table table-bordered">
        <tbody>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold">رسوم الهبوط</th>
                <th>{{$payment->landing_fee ?? '-'}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold">خدمات ملاحية</th>
                <th colspan="4">{{$payment->navagation_fee ?? ''}}</th>

            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> أستخدام الأضواء نهاراً</th>
                <th>{{$payment->day_light_fee ?? '-'}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> أستخدام الجسور الهوائية </th>
                <th colspan="3">{{$payment->skyWalkFee_fee ?? '-'}}</th>
            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> أستخدام جهاز الطاقة بالجسر </th>
                <th>{{$payment->sky_walk_power_fee ?? '-'}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> رسوم إستعمال المحطة </th>
                <th>{{$payment->parking_fee}}</th>


                <th style="background:#ddd" class=" text-dark font-weight-bold"> رسوم موقف رجال أعمال </th>
                <th>{{$payment->vip_parking_fee}}</th>

            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> رسوم الانتظار </th>
                <th>{{$payment->waiting_fee}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> رسوم الإيواء </th>
                <th>{{$payment->overnight_fee}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> عدد سيارات الإطفاء </th>
                <th>{{$payment->cars_count ?? '-'}}</th>
            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> رسوم الإيواء </th>
                <th>{{$payment->firefighting_service_fee}}</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> خدمة الإرشاد الأرضي </th>
                <th colspan="3">{{$payment->ground_guidance_service_fee ?? '-'}}</th>
            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> تخفيض</th>
                <th>{{$payment->discount ?? '-'}}</th>

                <th  style="background:#ddd" class=" text-dark font-weight-bold"> سعر الصرف</th>
                <th colspan="3">{{$payment->usdExchange ?? '-'}}</th>
            </tr>
            <tr>
                <th style="background:#ddd" class=" text-dark font-weight-bold"> الإجمالي</th>
                <th>{{$payment->total ?? '-'}} د.ل</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> الإجمالي النهائي</th>
                <th>{{$payment->full_total ?? '-'}} د.ل</th>

                <th style="background:#ddd" class=" text-dark font-weight-bold"> الإجمالي بالدولار</th>
                <th>{{$payment->usd_total ?? '-'}} $ </th>
            </tr>
        </tbody>
    </table>
    <div class="configs" style="padding: 40px">
        <div class="row">
            <div class="col-print-6" style="text-align: left !important">
                <p class="mb-3" style="text-align: center !important"> اعتماد الموظف المختص : <br> <span
                        style="margin-top: 20px"> .............................................................</span></p>
            </div>
            <div class="col-print-6">
                <p class="mb-3" style="text-align: center !important"> اعتماد استلام الخزينة : <br> <span
                        style="margin-top: 20px"> .............................................................</span></p>
            </div>
        </div>
    </div>
@endsection
<style>
    .col-print-1 {
        width: 8%;
        float: left;
    }

    .col-print-2 {
        width: 16%;
        float: left;
    }

    .col-print-3 {
        width: 25%;
        float: left;
    }

    .col-print-4 {
        width: 33%;
        float: left;
    }

    .col-print-5 {
        width: 42%;
        float: left;
    }

    .col-print-6 {
        width: 50%;
        float: left;
    }

    .col-print-7 {
        width: 58%;
        float: left;
    }

    .col-print-8 {
        width: 66%;
        float: left;
    }

    .col-print-9 {
        width: 75%;
        float: left;
    }

    .col-print-10 {
        width: 83%;
        float: left;
    }

    .col-print-11 {
        width: 92%;
        float: left;
    }

    .col-print-12 {
        width: 100%;
        float: left;
    }
</style>
