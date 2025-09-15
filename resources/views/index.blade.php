@extends('layouts.app')
@section('title', 'الرئيسية')

@section('content')
<div >
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-heading p-3">
                    <div class="mini-stat-icon float-right"><i class="mdi mdi-airplane-takeoff bg-primary  text-white"></i></div>
                    <div>
                        <h5 class="font-16">المطارات</h5>
                    </div>
                    <h3 class="mt-2  d-inline"> {{$airports_count}}</h3><small class="text-muted d-inline">مطار</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-primary" style="width: 100%;"></div>
                    </div>
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('airports.index')}}">عرض الكل</a></span></p>
                </div>
            </div>
        </div>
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
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('flight_companies.index')}}">عرض الكل</a></span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-heading p-3">
                    <div class="mini-stat-icon float-right"><i class="mdi mdi-home-city bg-danger  text-white"></i></div>
                    <div>
                        <h5 class="font-16">شركات مصنعة للطائرات</h5>
                    </div>
                    <h3 class="mt-2  d-inline">{{$airplane_manufacturers_count}}</h3><small class="text-muted d-inline">شركة</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-danger" style="width: 100%;"></div>
                    </div>
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('airplane_manufacturers.index')}}">عرض الكل</a></span></p>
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
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('airplanes.index')}}">عرض الكل</a></span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-heading p-3">
                    <div class="mini-stat-icon float-right"><i class="mdi mdi-airplane-takeoff bg-primary  text-white"></i></div>
                    <div>
                        <h5 class="font-16">طراز الطائرات</h5>
                    </div>
                    <h3 class="mt-2  d-inline">{{$model_types_count}}</h3><small class="text-muted d-inline">طراز</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-primary" style="width: 100%;"></div>
                    </div>
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('model_types.index')}}">عرض الكل</a></span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-heading p-3">
                    <div class="mini-stat-icon float-right"><i class="mdi mdi-account-group bg-success  text-white"></i></div>
                    <div>
                        <h5 class="font-16">المستخدمين</h5>
                    </div>
                    <h3 class="mt-2  d-inline">{{$users_count}}</h3><small class="text-muted d-inline">مستخدم</small>
                    <div class="progress mt-2" style="height: 4px;">
                        <div role="progressbar" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-success" style="width: 100%;"></div>
                    </div>
                    <p class="text-muted mt-2 mb-0"><span class="float-right"><a href="{{route('users.index')}}">عرض الكل</a></span></p>
                </div>
            </div>
        </div>
        <div class="container">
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
        </div>
        <h5 class="text-left mb-3">إحصائية المطارات</h5>
        <div class="row">
            @foreach ($airports as $airport)
            <div class="col-lg-4">
                <div class="card" style="border-radius: 30px; overflow:hidden;">
                    <div class="card-header bg-primary text-center text-light font-weight-bold"> {{$airport->name}}</div>
                    <div class="card-body">
                            <div  class="count bg-light border box-shadow p-2 mb-2 rounded"> <span class="font-16"> تعهدات الرسوم  :</span> <span class="font-14 text-primary" dir="rtl"> 
                                <a href="/payment-pledges?status_id=4&pending=1&airport_id={{$airport->id}}">
                                    {{$airport->LandingBills->where('type', 'payment')->whereNull('invoice_id')->where('status_id', 4)->count()}} / {{$airport->LandingBills->where('type', 'payment')->whereNotNull('invoice_id')->where('status_id', 4)->count()}}  تعهد 
                                </a>
                            </span>
                                <a href="/payment-pledges?status_id=2">
                                    @if ($airport->landingBills->where("type", 'payment')->where('status_id', 2)->count() != 0)
                                    <span class="badge badge-danger">
                                        + {{$airport->landingBills->where("type", 'payment')->where('status_id', 2)->count()}}
                                    </span>
                                    @endif
                                </a>
                            </span>
                        </div>
                        <div class="count bg-light border box-shadow p-2 my-2 rounded"> <span class="font-16">  إيصالات الايداع  :</span> <span class="font-14 text-primary">{{$airport->LandingBills->where('type', 'deposit')->count()}} إيصال</span></div>
                        <div  class="count bg-light border box-shadow p-2 my-2 rounded"> <span class="font-16">   فواتير الهبوط  :</span> 
                            <a href="/landing-bills?status_id=4&pending=1&airport_id={{$airport->id}}">
                                <span class="font-14 text-primary">{{$airport->LandingBills->where('type', 'bill')->where('status_id', 4)->whereNull('invoice_id')->count()}} / {{$airport->LandingBills->where('type', 'bill')->where('status_id', 4)->whereNotNull('invoice_id')->count()}} فاتورة  </span>
                            </a>
                        <a href="/landing-bills?status_id=2&airport_id={{$airport->id}}">
                            @if ($airport->landingBills->where("type", 'bill')->where('status_id', 2)->count() != 0)
                            <span class="badge badge-danger">
                                + {{$airport->landingBills->where("type", 'bill')->where('status_id', 2)->count()}}
                            </span>
                            @endif
                        </a>
                    </div>
                    <div  class="count bg-light border box-shadow p-2 mb-2 rounded"> <span class="font-16">  ضرائب المغادرة  :</span> <span class="font-14 text-primary" dir="rtl"> 
                        <a href="/departure-bills?status_id=4&pending=1&airport_id={{$airport->id}}">
                            {{$airport->departureBills->where('status_id', 4)->count()}} / {{$airport->departureBills->where('status_id', 4)->count()}}  ضريبة
                        </a>
                    </span>
                        <a href="/payment-pledges?status_id=2">
                            @if ($airport->landingBills->where("type", 'payment')->where('status_id', 2)->count() != 0)
                            <span class="badge badge-danger">
                                + {{$airport->landingBills->where("type", 'payment')->where('status_id', 2)->count()}}
                            </span>
                            @endif
                        </a>
                    </span>
                </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="container">
        
    </div>
    @foreach ($airports as $airport)
    <div class="modal fade" id="pladges_{{$airport->id}}" tabindex="-1" role="dialog" aria-labelledby="pladges_{{$airport->id}}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="pladges_{{$airport->id}}Label">عرض تعهدات دفع رسوم </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="{{route('reports.index')}}" >
                <div class="modal-body">
                    <div class="container">
                        <h6 class="text-center text-primary m-3">{{$airport->name}}</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group text-left" dir="rtl">
                                    <label for="" class="text-left d-block">من تاريخ</label>
                                    <input type="date" name="from_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group text-left">
                                    <label for="" class="text-left d-block">الى تاريخ</label>
                                    <input type="date" name="to_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="printPlafges">طباعة</label>
                                    <input type="checkbox" id="printPlafges" name="print" value="1">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="type" value=1">
                    <input type="hidden" name="landscape" value="1">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">عرض </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="deposit_{{$airport->id}}" tabindex="-1" role="dialog" aria-labelledby="deposit_{{$airport->id}}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="deposit_{{$airport->id}}Label">عرض   إيصالات الايداع </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="{{route('reports.index')}}" >
                <div class="modal-body">
                    <div class="container">
                        <h6 class="text-center text-primary m-3">{{$airport->name}}</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group text-left" dir="rtl">
                                    <label for="" class="text-left d-block">من تاريخ</label>
                                    <input type="date" name="from_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group text-left">
                                    <label for="" class="text-left d-block">الى تاريخ</label>
                                    <input type="date" name="to_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="printDep">طباعة</label>
                                    <input type="checkbox" name="print" id="printDep">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="type" value="2">
                    <input type="hidden" name="landscape" value="1">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">عرض </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="landing_{{$airport->id}}" tabindex="-1" role="dialog" aria-labelledby="landing_{{$airport->id}}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="landing_{{$airport->id}}Label">عرض فواتير الهبوط </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="{{route('reports.index')}}" >
                <div class="modal-body">
                    <div class="container">
                        <h6 class="text-center text-primary m-3">{{$airport->name}}</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group text-left" dir="rtl">
                                    <label for="" class="text-left d-block">من تاريخ</label>
                                    <input type="date" name="from_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group text-left">
                                    <label for="" class="text-left d-block">الى تاريخ</label>
                                    <input type="date" name="to_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="printDep">طباعة</label>
                                    <input type="checkbox" name="print" id="printDep">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="type" value="3">
                    <input type="hidden" name="landscape" value="1">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">عرض </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="departure_{{$airport->id}}" tabindex="-1" role="dialog" aria-labelledby="departure_{{$airport->id}}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="departure_{{$airport->id}}Label">عرض ضرائب مغادرة الركاب </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="{{route('reports.index')}}" >
                <div class="modal-body">
                    <div class="container">
                        <h6 class="text-center text-primary m-3">{{$airport->name}}</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group text-left" dir="rtl">
                                    <label for="" class="text-left d-block">من تاريخ</label>
                                    <input type="date" name="from_date" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group text-left">
                                    <label for="" class="text-left d-block">الى تاريخ</label>
                                    <input type="date" name="to_date" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="type" value="4">
                    <input type="hidden" name="landscape" value="1">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                    <button type="submit" class="btn btn-primary">عرض </button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endforeach
</div>
@endsection