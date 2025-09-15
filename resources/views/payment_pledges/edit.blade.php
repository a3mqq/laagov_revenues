@extends('layouts.user_app')
@section('title', 'تحديث تعهد دفع رسوم')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);"> تعهدات دفع رسوم</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تحديث تعهد دفع رسوم</a></li>
@endsection
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.2.0/dist/css/datepicker.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/AdrianVillamayor/Wizard-JS@1.7.6/styles/css/main.css" integrity="sha256-btHibfSEWQ4O0dUO3Jo22dZVkFr4T75RU7+EU5SGS0A=" crossorigin="anonymous">
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <payments.edit uid="{{$payment->id}}" page="payment" />
    </div>
</div>
@endsection