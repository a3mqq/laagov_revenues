@php $without_logo=1; @endphp
@extends('layouts.a4')
@section('title', 'كشف إيصالات الإيداع')
@section('header')

<table style="width:90% !important">
    <thead class="text-center">
        <tr class="text-center">
            <td class="text-center">
                @if($flight_company) <small>شركة الطيران : {{$flight_company->name}} - {{$flight_company->code}} </small> <br /> @endif
                <small>التاريخ : {{date('Y-m-d')}}</small> /
                <small>المستخدم : {{Auth::user()->name}}</small>
            </td>
            <td class="text-center">

                <div class="text-center">
                    <img src="{{asset('/assets/images/logo-primary.svg')}}" width="160" /> <br>
                    <small>دولة ليبيا</small><br />
                    <small>وزارة المواصلات والنقل</small><br />
                    <small>مصلحة المطارات</small><br />
                    <small>كشف إيصالات الإيداع</small>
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
<table class="printable-table">
    <thead>
        <tr class="small">
            <th>#</th>
            <th>الإشاري</th>
            <th>شركة الطيران</th>
            <th>رقم الايداع</th>
            <th>تاريخ الدفع</th>
            <th>القيمة ( دينار ليبي )</th>
            <th>القيمة ( دولار امريكي )</th>
            <th>الإنشاء</th>
        </tr>
    </thead>
    <tbody>
        @php
        $total = 0 ;
        $total_usd = 0 ;
        @endphp
        @foreach($deposit_receipts as $deposit_receipt)
        <tr>
            <td>{{$loop->index+1}}</td>
            <td>{{$deposit_receipt->id}}</td>
            <td>{{$deposit_receipt->flight_company ? $deposit_receipt->flight_company->name : ''}}</td>
            <td>{{$deposit_receipt->deposit_number}}</td>
            <td>
                {{ $deposit_receipt->payment_date }}
            </td>
            <td>{{number_format($deposit_receipt->amount,3)}}</td>
            <td>{{number_format($deposit_receipt->amount_usd,3)}} $</td>
            <td>
                {{ $deposit_receipt->created_at }}
            </td>
        </tr>
        @php
        $total += $deposit_receipt->amount ;
        $total_usd += $deposit_receipt->amount_usd ;
        @endphp
        @endforeach

    </tbody>
    <thead>
        <tr>
            <td colspan="5">الإجماليــــــات</td>
            
            <td>{{number_format($total,3)}}</td>
            <td>{{number_format($total_usd,3)}} $</td>
            <td></td>
        </tr>
    </thead>
</table>
@endsection