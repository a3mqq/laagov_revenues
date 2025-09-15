@extends('layouts.app')
@section('title', 'تعديل بيانات نوع نموذج')


@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تصنيف طراز الطائرة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل بيانات نوع نموذج</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('model_types.update', ['model_type' => $model_type->id]) }}" class="row" method="POST">
                    @method('PATCH')
                    @csrf
                    <div class="col-lg-12">
                        <custom-input name_ar="الاسم" name="name" value="{{ old('name', $model_type->name) }}" required />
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