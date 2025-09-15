@php $without_logo=1; @endphp
@extends('layouts.a4')
@section('title', 'كشف حساب تعهدات بدفع رسوم')
@section('header')

<table style="width:90% !important">
    <thead class="text-center">
        <tr class="text-center">
            <td class="text-center">
                @isset($flight_company)
                <small>شركة الخدمية : {{$flight_company->name}} - {{$flight_company->code}} </small> <br />
                @endisset
                <small>التاريخ : {{date('Y-m-d')}}</small> /
                <small>المستخدم : {{Auth::user()->name}}</small>
            </td>
            <td class="text-center">

                <div class="text-center">
                    <img src="{{asset('/assets/images/logo-primary.svg')}}" width="160" /> <br>
                    <small>دولة ليبيا</small><br />
                    <small>وزارة المواصلات والنقل</small><br />
                    <small>مصلحة المطارات</small><br />
                    <small>كشف حساب رسوم   تعهدات بدفع رسوم</small>
                </div>
            </td>
            <td class="text-center">
                <small>من تاريخ : {{request('from_date')}} </small> <br />
                <small>إلى تاريخ : {{request('to_date')}} </small> <br />
            </td>
        </tr>
    </thead>
</table>
@endsection

@section('content')
<table class="printable-table" dir="ltr">
    <thead>
        <tr class="small">
            <th>#</th>
            <th>التاريخ <br/>DATE</th>
            <th>علامة النداء <br/> REG</th>
            <th>الطراز <br/> TYPE </th>
            <th>الوصول <br/>  A.T.A</th>
            <th>الإقلاع <br/> A.T.D </th>
            <th>مدة المكوث <br/>  P.O.S</th>
            <th>تاريخ الإقلاع <br/>  D.O.D</th>
            <th>ر/ الهبوط <br/>  LANDING</th>
            <th>م/ خدمات <br/>  NAV.S</th>
            <th>ر/ الإنتظار <br/> WAITING </th>
            <th>أستعمال المحطة الارضية والجسول والطاقة ورجال الأعمال <br/>  Station + SkyWalk + SkyWalk</th>
            <th>ر/ الإيواء <br/>  </th>
            <th>ر/ الإرشاد والمطافي <br/>  </th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $payment)
        <tr class="small">
            <td>{{$loop->index+1}}</td>
            <td>{{$payment->create_date}}</td>
            <td>{{$payment->airplane ? $payment->airplane->registration_id : ''}}</td>
            <td>{{$payment->airplane ? $payment->airplane->airplane_model->name : ''}}</td>
            <td style="padding: 0"><span dir="ltr">{{date('H:i', strtotime($payment->departure_hour . ":" . $payment->departure_minute))}}</span> </td>
            <td style="padding: 0"> <span dir="ltr">{{date('H:i', strtotime($payment->arrival_hour . ":" . $payment->arrival_minute))}}</span> </td>
            <td>{{ $payment->total_hours . ":" . $payment->total_minutes }}</td>
            <td>{{number_format($payment->landing_fee,2)}}</td>
            <td>{{number_format($payment->navagation_fee,2)}}</td>
            <td>{{number_format($payment->waiting_fee,2)}}</td>
            <td>{{number_format(($payment->sky_walk_fee + $payment->sky_walk_power_fee + $payment->parking_fee + $payment->vip_parking_fee),2)}}</td>
            <td>{{number_format($payment->overnight_fee,2)}}</td>
            <td>{{number_format(($payment->firefighting_service_fee + $payment->runway_coordination_fee ),2)}}</td>
        </tr>
        @endforeach
    </tbody>

</table>
@endsection