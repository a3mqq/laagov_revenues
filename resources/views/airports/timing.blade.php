@extends('layouts.app')
@section('title', 'بيانات الشروق والغروب')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">المطارات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">بيانات الشروق والغروب</a></li>
@endsection




@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('airports.timing.store',['airport'=>$airport]) }}" class="row" method="POST">
                    @csrf

                    <div class="col-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>الشهر</th>
                                    <th>الشروق - النصف الأول</th>
                                    <th>الغروب - النصف الأول</th>
                                    <th>الشروق - النصف الثاني</th>
                                    <th>الغروب - النصف الثاني</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($airport->times as $time)
                                <tr>

                                    <td class="text-center text-primary">
                                        {{$loop->iteration}}
                                        <input type="hidden" class="form-control" step="1" min="1" max="12" name="month[]" value="{{$time->month}}" />
                                        <input type="hidden" name="ids[]" value="{{$time->id}}">
                                    </td>

                                    <td>
                                        <i-time name="first_half_sun_rise[]" value="{{$time->first_half_sun_rise}}" />
                                    </td>
                                    <td>
                                        <i-time name="first_half_sun_set[]" value="{{$time->first_half_sun_set}}" />
                                    </td>
                                    <td>
                                        <i-time name="second_half_sun_rise[]" value="{{$time->second_half_sun_rise}}" />
                                    </td>
                                    <td>
                                        <i-time name="second_half_sun_set[]" value="{{$time->second_half_sun_set}}" />
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-12 mb-2 text-left" dir="rtl">
                        <button class="btn btn-primary" type="submit">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->



@endsection