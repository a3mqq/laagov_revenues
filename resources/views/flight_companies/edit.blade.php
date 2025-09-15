@extends('layouts.app')
@section('title', 'تعديل بيانات شركة الطياران')


@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">شركات الطيران</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل بيانات شركة الطياران</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('flight_companies.update', $flightCompany->id) }}" class="row" method="POST" enctype="multipart/form-data">
                    @method('PATCH')
                    @csrf
                    <div class="col-lg-6">
                        <custom-input name_ar="اسم الشركة" value="{{ old('name', $flightCompany->name) }}" name="name" required />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="علامة النداء " value="{{ old('code',$flightCompany->code) }}" name="code" required />
                    </div>
                    <div class="col-lg-12 form-group">
                        <label for="type">نوع الشركة</label>
                        <select class="form-control" name="type" id="type" required>
                            <option @if($flightCompany->type == 1) selected @endif value="1">مجدولة</option>
                            <option @if($flightCompany->type == 2) selected @endif value="2">عارضة</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="شعار الشركة" value="{{ old('logo') }}" name="logo" type="file" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="العنوان" value="{{ old('address',$flightCompany->address) }}" name="address" required />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection