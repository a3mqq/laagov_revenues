@extends('layouts.user_app')
@section('title', 'الرئيسية')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-heading p-3">
                <div class="mini-stat-icon float-right"><i class="mdi mdi-office-building bg-warning  text-white"></i></div>
                <div>
                    <h5 class="font-16">شركات الطيران</h5>
                </div>
                <h3 class="mt-2  d-inline">{{$flight_companies_count}} </h3><small class="text-muted d-inline">شركة</small>
                <div class="progress mt-2" style="height: 4px;">
                    <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-warning" style="width: 100%;"></div>
                </div>
                <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('airports.flight_companies_index')}}">عرض الكل</a></span></p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-heading p-3">
                <div class="mini-stat-icon float-right"><i class="mdi mdi-airplane bg-info  text-white"></i></div>
                <div>
                    <h5 class="font-16">الطائرات</h5>
                </div>
                <h3 class="mt-2  d-inline">{{$airplanes_count}}</h3><small class="text-muted d-inline">طائرة</small>
                <div class="progress mt-2" style="height: 4px;">
                    <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-info" style="width: 100%;"></div>
                </div>
                <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('airports.airplanes_index')}}">عرض الكل</a></span></p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-heading p-3">
                <div class="mini-stat-icon float-right"><i class="mdi mdi-account-group bg-success  text-white"></i></div>
                <div>
                    <h5 class="font-16">مستخدمي المطار</h5>
                </div>
                <h3 class="mt-2  d-inline">{{$users_count}}</h3><small class="text-muted d-inline">مستخدم</small>
                <div class="progress mt-2 mb-2" style="height: 4px;">
                    <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-success" style="width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-light">بحث عن إيصال إيداع</div>
                <div class="card-body">
                    <form action="/deposit-receipts/find">
                        <label for="">اشاري الايصال</label>
                        <input type="number" name="id" class="form-control">
                        <div class="form-group">
                            <button class="btn btn-primary mt-2">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-light">بحث عن  فاتورة هبوط</div>
                <div class="card-body">
                    <form action="/landing-bills/find">
                        <label for="">اشاري الفاتورة</label>
                        <input type="number" name="id" class="form-control">
                        <div class="form-group">
                            <button class="btn btn-primary mt-2">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-light">بحث عن  ضريبة مغادرة الركاب</div>
                <div class="card-body">
                    <form action="/departure-bills/find">
                        <label for="">اشاري الفاتورة</label>
                        <input type="number" name="id" class="form-control">
                        <div class="form-group">
                            <button class="btn btn-primary mt-2">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-light">بحث عن   تعهد دفع رسوم</div>
                <div class="card-body">
                    <form action="/payment-pledges/find">
                        <label for="">اشاري الفاتورة</label>
                        <input type="number" name="id" class="form-control">
                        <div class="form-group">
                            <button class="btn btn-primary mt-2">بحث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-light">
                    تعهدات بدفع رسوم
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $status_airport_1 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_1 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_2 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_3 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_4 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 4)->where('airport_id', auth()->user()->airport_id)->count();
                        @endphp
                        <div class="col-md-4">
                            <a href="/payment-pledges?status_id=1" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-warning text-light">
                                      تحت مراجعة رئيس القسم : <span>{{$status_1}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/payment-pledges?status_id=2" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-info text-light">
                                       تحت مراجعة المصلحة : <span>{{$status_2}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/payment-pledges?status_id=4" class="d-block">
                                <div class="card card-success">
                                    <div class="card-header bg-success text-light">
                                       مكتملة : <span>{{$status_4}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-light">
                    فواتير الهبوط
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $status_airport_1 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_1 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_2 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_3 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_4 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 4)->where('airport_id', auth()->user()->airport_id)->count();
                        @endphp
                        <div class="col-md-4">
                            <a href="/landing-bills?status_id=1" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-warning text-light">
                                      تحت مراجعة رئيس القسم : <span>{{$status_1}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/landing-bills?status_id=2" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-info text-light">
                                       تحت مراجعة المصلحة : <span>{{$status_2}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/landing-bills?status_id=4" class="d-block">
                                <div class="card card-success">
                                    <div class="card-header bg-success text-light">
                                       مكتملة : <span>{{$status_4}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-light">
                   ضرائب مغادرة الركاب
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $status_airport_1 = \App\Models\departureBill::where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_1 = \App\Models\departureBill::where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_2 = \App\Models\departureBill::where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_3 = \App\Models\departureBill::where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
                            $status_4 = \App\Models\departureBill::where('status_id', 4)->where('airport_id', auth()->user()->airport_id)->count();
                        @endphp
                        <div class="col-md-4">
                            <a href="/departure-bills?status_id=1" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-warning text-light">
                                      تحت مراجعة رئيس القسم : <span>{{$status_1}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/departure-bills?status_id=2" class="d-block">
                                <div class="card">
                                    <div class="card-header bg-info text-light">
                                       تحت مراجعة المصلحة : <span>{{$status_2}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/departure-bills?status_id=4" class="d-block">
                                <div class="card card-success">
                                    <div class="card-header bg-success text-light">
                                       مكتملة : <span>{{$status_4}}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <h6 class="card-header bg-primary text-white mt-0">أخر إيصالات الإيداع</h6>
            <div class="card-body">
                <table class="table table-striped table-bordered table-sm  " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>شركة الطيران</th>
                            <th>رقم الايداع</th>
                            <th>تاريخ الدفع</th>
                            <th>القيمة ( د.ل )</th>
                            <th>القيمة ( USD ) </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deposit_receipts as $deposit_receipt)
                        <tr>
                            <td>{{$deposit_receipt->id}}</td>
                            <td>{{$deposit_receipt->flight_company ? $deposit_receipt->flight_company->name : ''}}</td>
                            <td>{{$deposit_receipt->deposit_number}}</td>
                            <td>
                                <custom-date date="{{ $deposit_receipt->payment_date }}" />
                            </td>
                            <td>{{number_format($deposit_receipt->amount,3)}} د.ل</td>
                            <td>{{number_format($deposit_receipt->amount_usd,3)}} $</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <h6 class="card-header bg-primary text-white mt-0">أخر فواتير الهبوط</h6>
            <div class="card-body">
                <table class="table table-striped table-bordered table-sm  " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم تسجيل الطائرة</th>
                            <th>المطار</th>
                            <th>شركة الطيران</th>
                            <th>قائد الطائرة</th>
                            <th>رقم الرحلة</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($bills as $bill)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$bill->airplane ? $bill->airplane->registration_id : ''}}</td>
                            <td>{{$bill->airport ? $bill->airport->name : ''}}</td>
                            <td>{{$bill->flight_company ? $bill->flight_company->name : ''}}</td>
                            <td>{{$bill->pilot_name}}</td>
                            <td>{{$bill->journey_number}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection