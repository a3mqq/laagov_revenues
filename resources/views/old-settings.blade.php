@extends('layouts.auth')
@section('title', 'العناصر')
@section('content')
    <div class="wrapper-page">
        <div class="card card-pages shadow-none" dir="rtl">
            <div class="card-body">
                <div class="my-2"> @include('layouts.messages')</div>
                <div class="text-center m-t-0 m-b-15 text-center mt-3 mb-5">
                    <a href="#" class="logo logo-admin"><img src="{{ asset('/assets/images/logo-primary.svg') }}"
                            width="200"></a>
                    <h5 class="text-primary text-center mt-2">إعدادات النظام</h5>
                </div>
                <div class="friends-suggestions">
                    <div>
                        <form action="{{ url('/settings') }}" class="row" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-12">
                                <h4 class="text-primaru">إعدادات العامة</h4>
                            </div>
                            <div class="col-12">
                                <custom-input name_ar="اسم الشركة" value="{{ old('name') ?? $data['name'] }}" name="name"
                                    required />
                            </div>
                            <div class="col-12">
                                <custom-input name_ar="شعار الشركة" name="logo" type="file" />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="اللون الأساسي" name="primary_color"
                                    value="{{ old('primary_color') ?? $data['primary_color'] }}" required type="color" />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="اللون الفرعي" name="secondary_color"
                                    value="{{ old('secondary_color') ?? $data['secondary_color'] }}" type="color" />
                            </div>
                            <div class="col-12">
                                <h6 class="text-primaru">العطل الأسبوعية</h6>
                                <div class="row">
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('sunday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="sunday" id="sunday"><label class="mx-1"
                                            for="sunday">الأحد</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('monday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="monday" id="monday"><label class="mx-1"
                                            for="monday">الأثنين</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('tuesday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="tuesday" id="tuesday"><label class="mx-1"
                                            for="tuesday">الثلاثاء</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('wednesday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="wednesday" id="wednesday"><label class="mx-1"
                                            for="wednesday">الأربعاء</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('thursday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="thursday" id="thursday"><label class="mx-1"
                                            for="thursday">الخميس</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('friday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="friday" id="friday"><label class="mx-1"
                                            for="friday">الجمعة</label></div>
                                    <div class="col-3"><input type="checkbox"
                                            @if (in_array('saturday', $data['weekends'])) checked @endif name="weekends[]"
                                            value="saturday" id="saturday"><label class="mx-1"
                                            for="saturday">السبت</label></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="mb-1">
                                <h4 class="text-primaru">إعدادات البريد</h4>
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="مرسل البريد"
                                    value="{{ old('mail_mailer') ?? $data['mail_mailer'] }}" name="mail_mailer"
                                    required />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="مضيف البريد" value="{{ old('mail_host') ?? $data['mail_host'] }}"
                                    name="mail_host" required />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="منفذ البريد" value="{{ old('mail_port') ?? $data['mail_port'] }}"
                                    name="mail_port" required />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="تشفير البريد"
                                    value="{{ old('mail_encryption') ?? $data['mail_encryption'] }}"
                                    name="mail_encryption" required />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="اسم المستخدم"
                                    value="{{ old('mail_username') ?? $data['mail_username'] }}" name="mail_username"
                                    required />
                            </div>
                            <div class="col-lg-6">
                                <custom-input name_ar="كلمة المرور"
                                    value="{{ old('mail_password') ?? $data['mail_password'] }}" name="mail_password"
                                    required />
                            </div>
                            <div class="col-lg-12">
                                <button class="btn btn-primary">حفظ الإعدادات</button>
                                <a class="btn btn-secondary" href="{{ url('/home') }}">الرئيسية</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
