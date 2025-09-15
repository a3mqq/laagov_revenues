@extends('layouts.app')
@section('title', 'تعديل بيانات المطار')


@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">المطارات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل بيانات المطار</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('airports.update', ['airport' => $airport->id]) }}" class="row" method="POST">
                    @method('PATCH')
                    @csrf
                    <div class="col-lg-12">
                        <custom-input name_ar="اسم المطار" name="name" value="{{ old('name', $airport->name) }}" required />
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="كود ICAO للمطار" value="{{ old('code') ?? $airport->code  }}" name="code" required />
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="المدينة" value="{{ old('city',$airport->city) }}" name="city" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="خط العرض" type="number" step="0.0000000000001" value="{{ old('lat',$airport->lat) }}" name="lat" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="خط الطول" type="number" step="0.0000000000001" value="{{ old('long',$airport->long) }}" name="long" />
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <div class="bg-info text-white py-1 px-4">
                                <h6>صلاحيات إحتساب قيمة الفاتورة</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="day_light_fee" name="day_light_fee" id="day_light_fee" {{ old('day_light_fee',($airport->invoiceValue ? $airport->invoiceValue->day_light_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="day_light_fee"> أستخدام الأضواء نهاراً</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sky_walk_fee" name="sky_walk_fee" id="sky_walk_fee" {{ old('sky_walk_fee',($airport->invoiceValue ? $airport->invoiceValue->sky_walk_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sky_walk_fee"> أستخدام الجسور الهوائية</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sky_walk_power_fee" name="sky_walk_power_fee" id="sky_walk_power_fee" {{ old('sky_walk_power_fee',($airport->invoiceValue ? $airport->invoiceValue->sky_walk_power_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sky_walk_power_fee"> أستخدام جهاز الطاقة بالجسر</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="vip_parking_fee" name="vip_parking_fee" id="vip_parking_fee" {{ old('vip_parking_fee',($airport->invoiceValue ? $airport->invoiceValue->vip_parking_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="vip_parking_fee"> رسوم موقف رجال أعمال</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="waiting_fee" name="waiting_fee" id="waiting_fee" {{ old('waiting_fee',($airport->invoiceValue ? $airport->invoiceValue->waiting_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="waiting_fee"> رسوم الانتظار</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="overnight_fee" name="overnight_fee" id="overnight_fee" {{ old('overnight_fee',($airport->invoiceValue ? $airport->invoiceValue->overnight_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="overnight_fee"> رسوم الإيواء</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="ground_guidance_service_Fee" name="ground_guidance_service_Fee" id="ground_guidance_service_Fee" {{ old('ground_guidance_service_Fee',($airport->invoiceValue ? $airport->invoiceValue->ground_guidance_service_Fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="ground_guidance_service_Fee"> خدمة الإرشاد الأرضي</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="firefighting_service_fee" name="firefighting_service_fee" id="firefighting_service_fee" {{ old('firefighting_service_fee',($airport->invoiceValue ? $airport->invoiceValue->firefighting_service_fee : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="firefighting_service_fee"> رسوم الإيواء</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <div class="checkbox checkbox-primary">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cars" name="cars" id="cars" {{ old('cars',($airport->invoiceValue ? $airport->invoiceValue->cars : '' )) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="cars"> سيارات الإطفاء</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection