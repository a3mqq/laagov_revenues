@extends('layouts.user_app')
@section('title', 'تحديث التعهد بدفع الرسوم رقم : '.$acconted_amount->id)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">القيم المحتسبة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تحديث التعهد بدفع الرسوم رقم : {{$acconted_amount->id}}</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('acconted_amounts.store') }}" class="row" method="POST">
                    @csrf
                    <div class="col-lg-6">
                        <custom-input list="payment_pledge_ids" name_ar="إشاري التعهد بالدفع" type="number" step="1" value="{{ old('payment_pledge_id',$acconted_amount->payment_pledge_id) }}" name="payment_pledge_id" required />
                    </div>
                    <datalist id="payment_pledge_ids">
                        @foreach($payment_pledge_ids as $pledge_id)
                        <option value="{{$pledge_id}}"> {{$pledge_id}} </option>
                        @endforeach
                    </datalist>
                    <div class="col-lg-6">
                        <custom-input name_ar="تاريخ التعهد بالدفع" type="datetime-local" value="{{ old('pledge_date',set_custom_date($acconted_amount->pledge_date)) }}" name="pledge_date" required />
                    </div>


                    <div class="col-lg-4">
                        <custom-input name_ar="القيمة الكلية " type="number" step="0.01" value="{{ old('total',$acconted_amount->payment_pledge_id) }}" name="total" required />
                    </div>
                    <div class="col-lg-4">
                        <custom-input name_ar="سعر الصرف" type="number" step="0.01" value="{{ old('exchange_rate',$acconted_amount->exchange_rate) }}" name="exchange_rate" required />
                    </div>
                    <div class="col-lg-4">
                        <custom-input name_ar="القيمة الكلية بالدولار" type="number" step="0.01" value="{{ old('total_usd',$acconted_amount->total_usd) }}" name="total_usd" required />
                    </div>

                    <div class="col-lg-12">
                        <custom-input name_ar="تاريخ الاحتساب" type="datetime-local" value="{{ old('account_date',set_custom_date($acconted_amount->account_date)) }}" name="account_date" required />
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