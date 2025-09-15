@extends('layouts.user_app')
@section('title', "تعديل إيصال ")

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">إيصالات  إيداع </a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة إيصال</a></li>
@endsection
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/AdrianVillamayor/Wizard-JS@1.7.6/styles/css/main.css" integrity="sha256-btHibfSEWQ4O0dUO3Jo22dZVkFr4T75RU7+EU5SGS0A=" crossorigin="anonymous">
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <payments.edit uid="{{$payment->id}}" page="payment" deposit="1" />
    </div>
</div>
@endsection