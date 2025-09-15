@extends('layouts.app')
@section('title', 'اعدادات النظام')
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30 rounded">
            <div class="card-header bg-primary text-light font-weight-bold rounded" style="border-radius: 5px !important">
                أسعار الصرف
            </div>
            <div class="card-body">
                <form action="{{route('settings_store')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">الدولار</label>
                                <input type="number" step="0.01" class="form-control" name="dollar" value="{{$dollar->value}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">اليورو</label>
                                <input type="number" step="0.01" class="form-control" name="euro"  value="{{$euro->value}}">
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">حفظ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->

@endsection

@section('scripts')
@endsection

