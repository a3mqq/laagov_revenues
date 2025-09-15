@extends('layouts.app')
@section('title', 'إضافة مستخدم جديد')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">إدارة مستخدمي النظام</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0);">إضافة مستخدم جديد</a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('users.store') }}" class="row" method="POST">
                    @csrf
                    <div class="col-lg-6">
                        <label for="">الاسم</label>
                        <input class="form-control" value="{{ old('name') }}" name="name" required />
                    </div>

                    <div class="col-lg-6">
                        <label for="">البريد الالكتروني</label>
                        <input class="form-control" type="email" value="{{ old('email') }}" name="email" required />
                    </div>

                    <div class="col-lg-6 form-group">
                        <label for="permission">الصلاحية</label>
                        <select class="form-control" onchange="setAirport()" name="permission" id="permission" required>
                            <option value="airport_user">موظف بالمطار </option>
                            <option value="airport_mng"> رئيس قسم الايرادات بالمطار </option>
                            {{-- <option value="mng_user"> موظف بالمصلحة </option> --}}
                            <option value="mng"> رئيس قسم الايرادات بالمصلحة </option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="">كلمة المرور</label>
                        <input  class="form-control" type="password" value="{{ old('password') }}" name="password" required />
                    </div>
                    <div class="col-lg-6">
                        <label for="">تأكيد كلمة المرور</label>
                        <input   class="form-control" type="password" value="{{ old('password_confirmation') }}" name="password_confirmation" required />
                    </div>
                    <div class="col-lg-6 form-group" id="airports">
                        <label for="airport_id"> المطار</label>
                        <select class="form-control select2" name="airport_id" id="airport_id" required>
                            @foreach($airports as $airport)
                            <option value="{{$airport->id}}">{{$airport->name}}</option>
                            @endforeach
                        </select>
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

@section('scripts')
<script>
    function setAirport() {
        let permission = document.getElementById('permission').value;
        if (permission == 'airport_user' || permission == 'airport_mng') {
            document.getElementById('airports').style.display = 'block';
        } else {
            document.getElementById('airports').style.display = 'none';
        }
    }
</script>
@endsection

