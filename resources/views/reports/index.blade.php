@extends('layouts.app')
@section('title', 'عرض تقارير')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <h6 class="card-header">كشف التعهدات بدفع الرسوم</h6>
            <div class="card-body">
                <form action="{{ route('payment_pledges.statement') }}" class="row" method="GET" target="_blank">
                    <input type="hidden" name="landscape" value="1">
                    <div class="col-lg-4">
                        <custom-input name_ar="مـــن تاريخ" type="date" value="{{ old('from_date') }}" name="from_date" required />
                    </div>
                    <div class="col-lg-4">
                        <custom-input name_ar="الـــى تاريخ" type="date" value="{{ old('to_date',date('Y-m-d')) }}" name="to_date" required />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm" type="submit">إنشاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection