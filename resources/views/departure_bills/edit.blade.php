@extends('layouts.user_app')
@section('title', "تعديل ضريبة مغادرة الركاب")

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">ضرائب مغادرة الركاب </a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل ضريبة مغادرة الركاب</a></li>
@endsection
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/AdrianVillamayor/Wizard-JS@1.7.6/styles/css/main.css" integrity="sha256-btHibfSEWQ4O0dUO3Jo22dZVkFr4T75RU7+EU5SGS0A=" crossorigin="anonymous">
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <departure.edit uid="{{$bill}}"></departure.edit>
        
    </div>
</div>
@endsection