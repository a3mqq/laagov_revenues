@extends('layouts.a4')
@section('title', 'طباعة شركات الطيران')
@section('content')
<table class="printable-table">
    <thead>
        <tr class="small">
            <th>#</th>
            <th>الشركة</th>
            <th>علامة النداء</th>
            <th>التصنيف</th>
            <th>النوع</th>
            <th>العنوان</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($airport->flight_companies as $flightCompany)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $flightCompany->name }}</td>
            <td>{{ $flightCompany->code }}</td>
            <td>{{ $flightCompany->type == 1 ? 'مجدولة' : 'عارضة' }}</td>
            <td>{{ $flightCompany->is_services == 1 ? 'شركة خدمية' : 'شركة طيران' }}</td>
            <td>{{ $flightCompany->address }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection