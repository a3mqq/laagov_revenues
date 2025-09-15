@extends('layouts.app')
@section('title', 'إضافة طراز طائرة')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">طراز الطائرات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة طراز طائرة</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('airplane_models.store') }}" class="row" method="POST">
                    @csrf
                    <div class="col-lg-6">
                        <custom-input name_ar="اسم الطراز" value="{{ old('name') }}" name="name" required />
                    </div>
                  
                    <div class="col-lg-6 form-group">
                        <label for="type"> النوع</label>
                        <select class="form-control select2" name="type" id="type" required>
                            @foreach($model_types as $model_type)
                            <option value="{{$model_type->id}}">{{$model_type->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-12 form-group">
                        <label for="airplane_manufacturer_id"> الشركة المصنعة</label>
                        <select class="form-control select2" name="airplane_manufacturer_id" id="airplane_manufacturer_id" required>
                            @foreach($airplane_manufacturers as $airplane_manufacturer)
                            <option value="{{$airplane_manufacturer->id}}">{{$airplane_manufacturer->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="الوزن بالطن" value="{{ old('weight') }}" name="weight" type="number" step="0.01" required />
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