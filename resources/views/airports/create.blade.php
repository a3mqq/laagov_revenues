@extends('layouts.app')
@section('title', 'إضافة مطار جديد')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">المطارات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة مطار جديد</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('airports.store') }}" class="row" method="POST">
                    @csrf
                    <div class="col-lg-12">
                        <custom-input name_ar="اسم المطار" value="{{ old('name') }}" name="name" required />
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="كود ICAO للمطار" value="{{ old('code') }}" name="code" required />
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="المدينة" value="{{ old('city') }}" name="city" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="خط العرض" type="number" step="0.0000000000001" value="{{ old('lat') }}" name="lat" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="خط الطول"  type="number" step="0.0000000000001" value="{{ old('long') }}" name="long" />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection