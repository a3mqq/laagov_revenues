@extends('layouts.auth')

@section('title', 'العناصر')

@section('content')
<div class="wrapper-page">

    <div class="card card-pages shadow-none" dir="rtl">

        <div class="card-body">
            <div class="text-center m-t-0 m-b-15 text-center mt-3 mb-5">
                <a href="#" class="logo logo-admin"><img src="{{ asset('/assets/images/logo-primary.svg') }}" width="220"></a>
            </div>
            <h3 class="text-center">تغيير كلمة السر</h3>
            <div class="friends-suggestions">
              <form action="/change-password-store" method="post">
                  @csrf
                  @method('POST')
                  <div class="form-group">
                      <label for="">كلمة السر <span class="text-danger">*</span></label>
                      <input type="password" name="password" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for=""> تأكيد كلمة السر <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div class="form-gro">
                    <button class="btn btn-primary btn-block">حفظ</button>
                    <a href="/" class="btn btn-secondary btn-block">رجوع</a>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
@endsection