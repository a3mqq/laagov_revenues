@extends('layouts.app')
@section('title', 'تعديل بيانات شركة مصنعة للطائرات')
 

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">شركات مصنعة للطائرات</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">تعديل بيانات شركة مصنعة للطائرات</a></li>
@endsection

@section('content')
    <div class="row" dir="rtl">
        <div class="col-12">
            <div class="card m-b-30">
                <div class="card-body">
                    <form action="{{ route('airplane_manufacturers.update', $airplaneManufacturer->id) }}"
                        class="row" method="POST" enctype="multipart/form-data">
                        @method('PATCH')
                        @csrf
                        <div class="col-lg-12">
                            <custom-input name_ar="اسم الشركة" value="{{ old('name', $airplaneManufacturer->name) }}"
                                name="name" required />
                        </div>
                        <div class="col-lg-12">
                            <custom-input name_ar="العنوان" value="{{ old('address', $airplaneManufacturer->address) }}"
                                name="address" required />
                        </div>
                        <div class="col-lg-12">
                            <custom-input name_ar="شعار الشركة" value="{{ old('logo') }}" name="logo" type="file" />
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
