@extends('layouts.a4')
@section('title', 'طباعة  ضريبة مغادرة الركاب')
@section('content')
<div class="configs">
    <div class="row">
        <h2 class="text-center">كشف حساب الى  : {{$flight_company}} </h2>
    </div>
    <div class="row">
        <div class="col-print-6" style="text-align: left !important">
            <p class="mb-3">المعد : ...........{{auth()->user()->name}}...........</p>
        </div>
        <div class="col-print-6">
            <p class="mb-3">التاريخ : ...............{{date('Y-m-d', time())}}......................</p>
        </div>
    </div>
</div>
<table class="printable-table">
    <thead>
        <tr class="small">
            <th>#</th>
            <th>البيان</th>
            <th>الشهر</th>
            <th>عدد الركاب</th>
            <th>المبلغ</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
        @endphp
        @foreach ($bills as $bill)
           @foreach ($bill->elements as $element)
           <span class="d-none" style="display: none !important">{{$total += $element->total}}</span>
           <tr>
               <td>{{$loop->index + 1}}</td>
               <td>{{$element->cost ? $element->cost->name : ''}}</td>
               <td>{{$bill->date}}</td>
               <td>{{$element->person}}</td>
               <td>{{$element->total}} د.ل</td>
           </tr>
           @endforeach
        @endforeach
        <tr>
            <td colspan="4">إجمالي المبلغ : {{$total}} د.ل </td>
        </tr>
    </tbody>
</table>
<div class="steps">
    <p>1- تعتبر هذه الفاتورة مستحقة الدفع في مدة 15 يوم من تاريخ الاستلام ولا يعتد بأي ملاحظة ترد بعد مضي 15 يوم من تاريخ الفاتورة</p>
</div>
<div class="configs" style="padding: 40px">
    <div class="row">
        <div class="col-print-6">
            <p class="mb-3" style="text-align: center !important">	  رئيس قسم تحصيل الايرادات  : <br> <span style="margin-top: 20px"> .............................................................</span></p>
        </div>
    </div>
</div>
@endsection
<style>
    .col-print-1 {width:8%;  float:left;}
    .col-print-2 {width:16%; float:left;}
    .col-print-3 {width:25%; float:left;}
    .col-print-4 {width:33%; float:left;}
    .col-print-5 {width:42%; float:left;}
    .col-print-6 {width:50%; float:left;}
    .col-print-7 {width:58%; float:left;}
    .col-print-8 {width:66%; float:left;}
    .col-print-9 {width:75%; float:left;}
    .col-print-10{width:83%; float:left;}
    .col-print-11{width:92%; float:left;}
    .col-print-12{width:100%; float:left;}
</style>