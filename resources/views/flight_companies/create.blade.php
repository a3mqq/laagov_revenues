@extends('layouts.app')
@section('title', 'إضافة شركة طيران جديدة')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">شركات الطيران</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة شركة طيران جديدة</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('flight_companies.store') }}" class="row" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="col-lg-6">
                        <custom-input name_ar="اسم الشركة" value="{{ old('name') }}" name="name" required />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="علامة النداء " value="{{ old('code') }}" name="code" required />
                    </div>
                    <div class="col-lg-6 form-group">
                        <label for="type">تصنيف الشركة</label>
                        <select class="form-control" name="type" id="type" required>
                            <option value="1">مجدولة</option>
                            <option value="2">عارضة</option>
                        </select>
                    </div>
                    <div class="col-lg-6"> 
                        <custom-input name_ar="شعار الشركة" value="{{ old('logo') }}" name="logo" type="file" />
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="العنوان" value="{{ old('address') }}" name="address" required />
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="is_services" value="{{request('is_services')}}">
                        <button class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection