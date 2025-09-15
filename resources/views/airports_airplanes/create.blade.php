@extends('layouts.user_app')
@section('title', 'إضافة طائرات للمطار')
@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">المطار</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة طائرات للمطار</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30 p-4">
            <div class="card-body">
                <form action="{{ route('airports.add_airplanes') }}" class="row" method="POST">
                    @csrf


                    @foreach($flight_companies as $flight_company)
                    <div class="alert alert-light border text-center py-1" role="alert">
                        <div class="text-center text-primary"><img src="{{Storage::url($flight_company->logo)}}" class="mr-2" width="40" alt="" /> {{$flight_company->name}} </div>
                    </div>
                    <ul class="list-group mb-2">
                        @foreach($flight_company->airplanes as $airplane)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <input type="checkbox" name="airplanes[]" value="{{$airplane->id}}" id="{{$airplane->id}}_" @if ($airport->airplanes->contains($airplane->id)) checked @endif>
                                <label for="{{$airplane->id}}_" class="m-0 p-0 mx-1"> 
                                {{$airplane->airplane_model ? $airplane->airplane_model->name : ''}} - {{$airplane->registration_id}}
                                </label>
                            </span>
                        </li>
                        @endforeach
                    </ul>
                    @endforeach
                    <div class="col-12 mt-2">
                        <button class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection