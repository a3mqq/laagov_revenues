@extends('layouts.user_app')
@section('title', 'البريد الوارد')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">البريد الوارد</a></li>
@endsection


@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <inbox />
    </div>
</div>
@endsection


