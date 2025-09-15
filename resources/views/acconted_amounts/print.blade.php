@extends('layouts.a4')
@section('title', 'طباعة القيم المحتسبة')
@section('content')
<table class="printable-table">
    <thead>
        <tr>
            <th>#</th>
            <th>الإشاري</th>
            <th>إشاري التعهد بالدفع</th>
            <th>تاريخ التعهد بالدفع</th>
            <th>القيمة الكلية</th>
            <th>سعر الصرف</th>
            <th>القيمة الكلية بالدولار</th>
            <th>تاريخ الاحتساب</th>
            <th>الإنشاء</th>
        </tr>
    </thead>
    <tbody>
        @foreach($acconted_amounts as $acconted_amount)
        <tr>
            <td>{{$loop->index+1}}</td>
            <td>{{$acconted_amount->id}}</td>
            <td>{{$acconted_amount->payment_pledge_id}}</td>
            <td>
                {{ $acconted_amount->pledge_date }}
            </td>
            <td>{{number_format($acconted_amount->total,3)}}</td>
            <td>{{number_format($acconted_amount->exchange_rate,3)}}</td>
            <td>{{number_format($acconted_amount->total_usd,3)}}</td>
            <td>
                {{ $acconted_amount->account_date }}
            </td>
            <td>
                {{ $acconted_amount->created_at }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection