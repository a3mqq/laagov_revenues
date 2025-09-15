@extends('layouts.a4')
@section('title', 'طباعة طائرات المطار')
@section('content')
<table class="printable-table">
    <thead>
        <tr class="small">
            <th>#</th>
            <th>علامة التسجيل</th>
            <th>الشركة المصنعة</th>
            <th>الشركة الطيران</th>
            <th>الطراز</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($airport->airplanes as $airplane)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $airplane->registration_id }}</td>
            <td>{{ $airplane->airplane_manufacturer ? $airplane->airplane_manufacturer->name : '' }}
            </td>
            <td>{{ $airplane->flight_company ? $airplane->flight_company->name : '' }} </td>

            <td>{{ $airplane->airplane_model ? $airplane->airplane_model->name : '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection