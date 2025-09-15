@extends('layouts.app')
@section('title', 'تعديل الطائرة')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات العامة</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">الطائرات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل الطائرة</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('airplanes.update', ['airplane' => $airplane]) }}" class="row" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="col-lg-12">
                        <custom-input name_ar="علامة النداء" value="{{ old('registration_id', $airplane->registration_id) }}" name="registration_id" required />
                    </div>

                    <div class="col-lg-4 form-group">
                        <label for="flight_company_id"> شركة الطيران</label>
                        <select class="form-control select2" name="flight_company_id" id="flight_company_id" required>
                            @foreach ($flight_companies as $flight_company)
                            <option value="{{ $flight_company->id }}" @if ($airplane->flight_company_id == $flight_company->id) selected @endif >{{ $flight_company->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="airplane_model_id"> الطراز</label>
                        <select class="form-control select2" name="airplane_model_id" id="airplane_model_id" required>
                            @foreach ($airplane_models as $airplane_model)
                            <option value="{{ $airplane_model->id }}" @if ($airplane->airplane_model_id == $airplane_model->id) selected @endif>{{ $airplane_model->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 form-group">
                        <label for="airplane_manufacturer_id"> الشركة المصنعة</label>
                        <select class="form-control select2" name="airplane_manufacturer_id" id="airplane_manufacturer_id" required>
                            @foreach ($airplane_manufacturers as $airplane_manufacturer)
                            <option value="{{ $airplane_manufacturer->id }}" @if ($airplane->airplane_manufacturer_id == $airplane_manufacturer->id) selected @endif>
                                {{ $airplane_manufacturer->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-12">
                        <custom-input name_ar="الملاحظات" value="{{ old('notes', $airplane->notes) }}" name="notes" />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection