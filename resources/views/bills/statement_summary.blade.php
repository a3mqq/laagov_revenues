@php $without_logo=1; @endphp
@php
$landingBills = $invoice->landingBills;
$pages_count = ceil($landingBills->count() / 10);
$total_landing_fee = $invoice->landingBills->sum('landing_fee');
$total_navigation_fee =  $invoice->landingBills->sum('navigation_fee');
$total_waiting_fee = $invoice->landingBills->sum('waiting_fee');
$total_overnight_fee = $invoice->landingBills->sum('overnight_fee');
$total_sky_walk_fee =  $invoice->landingBills->sum('sky_walk_fee') + $invoice->landingBills->sum('sky_walk_power_fee') + $invoice->landingBills->sum('parking_fee') + $invoice->landingBills->sum('vip_parking_fee');
$total_runway_coordination_fee = $invoice->landingBills->sum('runway_coordination_fee');
$total_firefighting_service_fee = $invoice->landingBills->sum('firefighting_service_fee');
$total_ground_guidance_service_Fee = $invoice->landingBills->sum('ground_guidance_service_Fee');
$total_total = $total_landing_fee + $total_navigation_fee + $total_waiting_fee + $total_overnight_fee + $total_sky_walk_fee + $total_runway_coordination_fee + $total_firefighting_service_fee + $total_ground_guidance_service_Fee;
$calc_stamp = ((float) $total_total * (5 / 1000) );
$total_stamp = $invoice->landingBills->sum('stamp_fee');
$total_full_total = $invoice->landingBills->sum('full_total');
@endphp
@extends('layouts.a4')
@section('title', 'كشف حساب رسوم هبوط ووقف الطائرات')
@section('header')
    <h1 class="text-center " style="font-size: 15px;">
        <small>دولة ليبيا</small><br />
        <small>وزارة المواصلات والنقل</small><br />
        <small>مصلحة المطارات</small><br />
        <small> {{$invoice->airport->name}} - {{$invoice->airport->code}}</small> <br />
    </h1>
    <h4 class="text-center" style="font-size: 28px;margin-top:20px;">
        قائمة حساب
    </h4>
    <p class="text-center" dir="ltr">
        Invoice
        No  :  <span class="font-weight-bold">  {{ $invoice->id }} {{$invoice->airport ? $invoice->airport->code : ""}}</span> رقم
    </p>
    <p class="text-center">
        إلى شركة {{ $invoice->flightCompany->name . ' - ' . $invoice->flightCompany->address }} TO
        COMPANY - NAME AND ADDRESS
    </p>
    <h5 class="text-center">
        رسوم هبوط ووقوف الطائرات <br>
        CHARGES FOR LANDING AND PARKING OF AIRPORTS
    </h5>
@endsection

@section('content')
    <table class="printable-table" dir="rtl">
        <thead>
            <tr class="small">
                <th>الخدمة <br> SERVICES</th>
                <th>التــاريـــخ والبيــان <br> DATE AND OTHER DETAILS</th>
                <th>المبلغ AMOUNT <br> دينار</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total_landing_fee = 0;
                $total_parking_fee = 0;
                $total_navagation_fee = 0;
                $total_waiting_fee = 0;
                $total_overnight_fee = 0;
                $total_sky_walk_fee = 0;
                $total_vip_parking_fee = 0;
                $total_runway_coordination_fee = 0;
                $total_firefighting_service_fee = 0;
                $total_stamp = 0;
                $total_sky_walk_power_fee = 0;
                $total_full_total = 0;
            @endphp
            @foreach ($invoice->landingBills as $bill)
                @php
                    $total_landing_fee += $bill->landing_fee;
                    $total_navagation_fee += $bill->navagation_fee;
                    $total_parking_fee += $bill->parking_fee;
                    $total_waiting_fee += $bill->waiting_fee;
                    $total_overnight_fee += $bill->overnight_fee;
                    $total_sky_walk_fee += $bill->sky_walk_fee;
                    $total_vip_parking_fee += $bill->vip_parking_fee;
                    $total_sky_walk_power_fee += $bill->sky_walk_power_fee;
                    $total_runway_coordination_fee += $bill->ground_guidance_service_Fee;
                    $total_firefighting_service_fee += $bill->firefighting_service_fee;
                    $total_stamp += $bill->stamp_fee;
                    $total_full_total += $bill->full_total;

                @endphp
            @endforeach
            <!--  + $bill->sky_walk_power_fee + $bill->parking_fee + $bill->vip_parking_fee -->
            <tr>
                <td class="text-right">هبوط <span class="mx-2 text-white"> - </span> LANDING</td>
                <td>من تاريخ : {{ date('Y-m-d', strtotime($invoice->from_date)) }} إلى تاريخ :
                    {{ date('Y-m-d', strtotime($invoice->to_date)) }}</td>
                <td>{{ number_format($total_landing_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">خدمات ملاحية <span class="mx-2 text-white"> - </span> NAV.S</td>
                <td></td>
                <td>{{ number_format($total_navagation_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">وقوف <span class="mx-2 text-white"> - </span> PARKING</td>
                <td></td>
                <td>{{ number_format($total_parking_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">رسوم إنتظار <span class="mx-2 text-white"> - </span> WAITING CHARGES</td>
                <td></td>
                <td>{{ number_format($total_waiting_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">جسور هوائية <span class="mx-2 text-white"> - </span> SKY WALKS</td>
                <td></td>
                <td>{{ number_format($total_sky_walk_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"> الطاقة بالجسر <span class="mx-2 text-white"> - </span> SKY WALKS POWER</td>
                <td></td>
                <td>{{ number_format($total_sky_walk_power_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"> موقف رجال الأعمال <span class="mx-2 text-white"> - </span> VIP STATION USE</td>
                <td></td>
                <td>{{ number_format($total_vip_parking_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"> مطافي <span class="mx-2 text-white"> - </span> CAR BOLWING</td>
                <td></td>
                <td>{{ number_format($total_firefighting_service_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"> إيواء <span class="mx-2 text-white"> - </span> OVERNIGHT</td>
                <td></td>
                <td>{{ number_format($total_overnight_fee, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right"> إرشاد أرضي <span class="mx-2 text-white"> - </span> FOLLOW ME</td>
                <td></td>
                <td>{{ number_format($total_runway_coordination_fee, 2) }}</td>
            </tr>
            <tr>
                <td style="border: none !important;"></td>
                <td style="border: none !important;" class="text-left"><strong>المجموع SUMATION</strong></td>
                <td>{{ number_format($total_total, 2) }}</td>
            </tr>
            <tr>
                <td style="border: none !important;"></td>
                <td style="border: none !important;" class="text-left"><strong>رسوم الدمغة STAMP DUTY</strong></td>
                <td>{{ number_format(ceil(ceil($total_total * 0.005) * 2) / 2, 2)  }}</td>
            </tr>
            <tr>
                <td style="border: none !important;"></td>
                <td style="border: none !important;" class="text-left"><strong>الإجمالي GRAND TOTAL</strong></td>
                <td>{{ number_format($total_total + ceil(ceil($total_total * 0.005) * 2) / 2, 2)}}</td>
            </tr>
            <tr>
                <td style="border: none !important;" colspan="3">
                    <div class="text-right">
                        <strong>الإجمـــالــــى بالحـــروف :
                            <to-arabic-words number="{{ $total_total + (ceil(ceil($total_total * 0.005) * 2) / 2) }}" appends="دينار فقط لا غير" />
                        </strong>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="border: none !important;" class="text-right" colspan="1"> الموظف المختص :
                        ........................................................................... <br> إيصال رقم
                        .............................................................................................
                        R.N</strong></td>
                <td style="border: none !important;" colspan="2" class="text-center">
                    <strong>الإجمالي بالدولار الأمريكي : .............................................. Total US $</strong>
                    <br>
                    <strong>التاريخ :
                        ..............................................................................................
                        DATE</strong> <br>
                    <div class="text-center">
                        <strong>
                            رئيس قسم تحصيل الايرادات <br>
                            ..................................................................................................
                        </strong>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="text-right mt-5 font-weight-bold">
        - تعتبر هذه الفاتورة مستحقة الدفع في مدة 15 يوم من تاريخ الاستلام ولا يعتد بأي ملاحظة ترد بعد مضي 15 يوم من تاريخ الفاتورة
    </div>
@endsection
