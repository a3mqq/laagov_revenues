@extends('layouts.app')
@section('title', 'تعديل بيانات المستخدم ')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إدارة مستخدمي النظام</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">تعديل بيانات المستخدم </a></li>
@endsection

@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">
            <div class="card-body">
                <form action="{{ route('users.update', ['user' => $user->id]) }}" class="row" method="POST">
                    @method('PATCH')
                    @csrf
                    <div class="col-lg-6">
                        <custom-input name_ar="الاسم" value="{{ old('name') ?? $user->name  }}" name="name" required />
                    </div>

                    <div class="col-lg-6">
                        <custom-input name_ar="البريد الإلكتروني" type="email" value="{{ old('email') ?? $user->email  }}" name="email" required />
                    </div>

                    <div class="col-lg-6 form-group">
                        <label for="permission">الصلاحية</label>
                        <select class="form-control" onchange="setAirport()" name="permission" id="permission" required>
                            <option value="airport_user" {{$user->airport_user ? "selected" : ""}}>موظف بالمطار </option>
                            <option value="airport_mng" {{$user->airport_mng ? "selected" : ""}}> رئيس قسم الايرادات بالمطار </option>
                            {{-- <option value="mng_user" {{$user->mng_user ? "selected" : ""}}> موظف بالمصلحة </option> --}}
                            <option value="mng" {{$user->mng ? "selected" : ""}}> رئيس قسم الايرادات بالمصلحة </option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="كلمة المرور" type="password" value="{{ old('password') }}" name="password" />
                    </div>
                    <div class="col-lg-6">
                        <custom-input name_ar="تأكيد كلمة المرور" type="password" value="{{ old('password_confirmation') }}" name="password_confirmation" />
                    </div>
                    <div class="col-lg-6 form-group" id="airports">
                        <label for="airport_id"> المطار</label>
                        <select class="form-control select2" name="airport_id" id="airport_id" required>
                            @foreach($airports as $airport)
                            <option {{$airport->id == $user->airport_id ? "selected" : ""}} value="{{$airport->id}}">{{$airport->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mb-2">
                        <alert type="info">أترك كلمة المرور فارغة إذ لا تريد تغيير كلمة المرور</alert>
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

@section('scripts')
@if(!$user->airport_id)
<script>
    document.getElementById('airports').style.display = 'none';
</script>
@endif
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