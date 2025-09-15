@extends('layouts.user_app')
@section('title', 'إضافة فاتورة هبوط')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">فواتير الهبوط</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إضافة فاتورة هبوط</a></li>
@endsection
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/AdrianVillamayor/Wizard-JS@1.7.6/styles/css/main.css" integrity="sha256-btHibfSEWQ4O0dUO3Jo22dZVkFr4T75RU7+EU5SGS0A=" crossorigin="anonymous">
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30 pb-4">
            <div class="card-body ">
                <form action="{{ route('bills.store') }}" class="wizard" id="formWizard" method="POST">
                    @csrf
                    <aside class="wizard-content container">
                        <div class="wizard-step" data-title="بيانات الرحلة">
                            <div class="row">
                                <div class="col-lg-4 form-group">
                                    <label for="flight_company_id">شركة الطيران</label>
                                    <select class="form-control select3" name="flight_company_id" id="flight_company_id">
                                        @foreach ($flight_companies as $flightCompany)
                                        <option value="{{ $flightCompany->id }}">{{ $flightCompany->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="قائد الطائرة" value="{{ old('pilot_name') }}" name="pilot_name" required />
                                </div>
                                <div class="col-lg-4 form-group">
                                    <label for="airplane_id">الطائرة</label>
                                    <select class="form-control select3" name="airplane_id" id="airplane_id">
                                        @foreach ($airplanes as $airplane)
                                        <option value="{{ $airplane->id }}">
                                            {{ $airplane->registration_id }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="رقم الرحلة" value="{{ old('journey_number') }}" name="journey_number" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="رقم الإيداع" value="{{ old('deposit_number') }}" name="deposit_number" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="علامة النداء" value="{{ old('call_sign') }}" name="call_sign" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="الغرض من الرحلة" value="{{ old('purpose') }}" name="purpose" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="نقطة الإقلاع" value="{{ old('departure_point') }}" name="departure_point" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="الوجهة" value="{{ old('destination') }}" name="destination" required />
                                </div>
                                <div class="col-lg-2 form-group">
                                    <label for="destination_type">نوع الوجهة</label>
                                    <select class="form-control" name="destination_type" id="destination_type">
                                        <option>داخلية</option>
                                        <option>خارجية</option>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="تاريخ وساعة الإقلاع" type="datetime-local" value="{{ old('arrival_time') }}" name="arrival_time" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="تاريخ وساعة الهبوط" type="datetime-local" value="{{ old('departure_time') }}" name="departure_time" required />
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="text-primary"> إجمالي الساعات</label>
                                        <div class="row">
                                            <div class="col-6"><input placeholder="أدخل الساعات هنا" type="number" name="total_hours" value="{{old('total_hours')}}" min="0" class="form-control" step="1" /></div>
                                            <div class="col-6"><input placeholder="أدخل الدقائق هنا" type="number" name="total_minutes" value="{{old('total_minutes')}}" min="0" class="form-control" /></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wizard-step" data-title="أحتساب القيمة">
                            <div class="row">
                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم الهبوط" type="number" step="0.01" value="{{ old('landing_fee') }}" name="landing_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="خدمات ملاحية" type="number" step="0.01" value="{{ old('navagation_fee') }}" name="navagation_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="تلقين" type="number" step="0.01" value="{{ old('brefing_fee') }}" name="brefing_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="أستخدام الأضواء نهاراً" type="number" step="0.01" value="{{ old('day_light_fee') }}" name="day_light_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="أستخدام الجسور الهوائية" type="number" step="0.01" value="{{ old('sky_walk_fee') }}" name="sky_walk_fee" required />
                                </div>

                                <div class="col-lg-2">
                                    <custom-input name_ar="أستخدام جهاز الطاقة بالجسر" type="number" step="0.01" value="{{ old('sky_walk_power_fee') }}" name="sky_walk_power_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم إستعمال المحطة" type="number" step="0.01" value="{{ old('parking_fee') }}" name="parking_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم موقف رجال أعمال" type="number" step="0.01" value="{{ old('vip_parking_fee') }}" name="vip_parking_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم الانتظار" type="number" step="0.01" value="{{ old('waiting_fee') }}" name="waiting_fee" required />
                                </div>

                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم الإيواء" type="number" step="0.01" value="{{ old('overnight_fee') }}" name="overnight_fee" required />
                                </div>
                                <div class="col-lg-2">
                                    <custom-input name_ar="رسوم خدمة مكافحة الحرائق" type="number" step="0.01" value="{{ old('firefighting_service_fee') }}" name="firefighting_service_fee" required />
                                </div>
                                <div class="col-lg-3">
                                    <custom-input name_ar="رسوم تنسيق المدرج" type="number" step="0.01" value="{{ old('runway_coordination_fee') }}" name="runway_coordination_fee" required />
                                </div>
                                <div class="col-lg-3">
                                    <custom-input name_ar="رسوم الطوابع" type="number" step="0.01" value="{{ old('stamp_fee') }}" name="stamp_fee" required />
                                </div>
                                <div class="col-lg-3">
                                    <custom-input name_ar="قيمة الخصم" type="number" step="0.01" value="{{ old('discount_value') }}" name="discount_value" required />
                                </div>
                                <div class="col-lg-3">
                                    <custom-input name_ar="سعر صرف الدولار" type="number" step="0.01" value="{{ old('usd_exchange_rate') }}" name="usd_exchange_rate" required />
                                </div>

                                <div class="col-lg-4">
                                    <custom-input name_ar="السيارات" type="number" step="0.01" value="{{ old('cars') }}" name="cars" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="الإجمالي" type="number" step="0.01" value="{{ old('total') }}" name="total" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="الإجمالي بـ الدولار" type="number" step="0.01" value="{{ old('usd_total') }}" name="usd_total" required />
                                </div>
                                <div class="col-lg-4">
                                    <custom-input name_ar="التاريخ" type="date" value="{{ old('date',date('Y-m-d')) }}" name="date" required />
                                </div>
                            </div>
                        </div>

                    </aside>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/gh/AdrianVillamayor/Wizard-JS@1.7.6/src/wizard.min.js" integrity="sha256-QzrpKWIcD392XcPfvfPPGT6kTt3nGem3edBeJ1qIowE=" crossorigin="anonymous"></script>
<script src="{{ asset('/assets/js/wizard.js') }}"></script>

@endsection