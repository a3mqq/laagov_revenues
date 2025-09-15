@extends('layouts.app')
@section('title', 'إضافة تصنيف جديد')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تصنيف طراز الطائرة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة تصنيف جديد</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('model_types.store') }}" class="row" method="POST">
                    @csrf
                    <div class="col-lg-12">
                        <custom-input name_ar="الاسم" value="{{ old('name') }}" name="name" required />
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