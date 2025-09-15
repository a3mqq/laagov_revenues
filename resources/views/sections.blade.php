@extends('layouts.auth')

@section('title', 'العناصر')

@section('content')
<div class="wrapper-page">

    <div class="card card-pages shadow-none" dir="rtl">

        <div class="card-body">
            <div class="text-center m-t-0 m-b-15 text-center mt-3 mb-5">
                <a href="#" class="logo logo-admin"><img src="{{ asset('/assets/images/logo-primary.svg') }}" width="220"></a>
            </div>
            <div class="friends-suggestions">
                {{-- manager of erp --}}
                @if(Auth::user()->mng && !Auth::user()->mng_user)
                <a href="{{ url('/home') }}" class="friends-suggestions-list">
                    <div class="border-bottom position-relative">
                        <div class="float-left mb-0 mr-3">
                            <img src="{{asset('/assets/images/sections/mng.svg')}}" width="200" alt="" class="rounded-circle thumb-md">
                        </div>
                        <div class="suggestion-icon float-right mt-2 pt-1">
                            <i class="mdi mdi-arrow-left-bold-circle"></i>
                        </div>

                        <div class="desc">
                            <h4 class="font-14 mb-1 pt-2 text-dark">إدارة مصلحة المطارات</h4>
                            <p class="text-muted">Airport Authority Management</p>
                        </div>
                    </div>
                </a>
                @endif
                {{-- User - manager of erp --}}
                @if(!Auth::user()->mng && Auth::user()->mng_user)
                <a href="{{ url('/home') }}" class="friends-suggestions-list">
                    <div class="border-bottom position-relative">
                        <div class="float-left mb-0 mr-3">
                            <img src="{{asset('/assets/images/sections/mng.svg')}}" width="200" alt="" class="rounded-circle thumb-md">
                        </div>
                        <div class="suggestion-icon float-right mt-2 pt-1">
                            <i class="mdi mdi-arrow-left-bold-circle"></i>
                        </div>

                        <div class="desc">
                            <h4 class="font-14 mb-1 pt-2 text-dark">  موظف بإدارة مصلحة المطارات</h4>
                            <p class="text-muted">User - Airport Authority Management</p>
                        </div>
                    </div>
                </a>
                @endif
                @if(Auth::user()->airport_id && Auth::user()->airport_mng)
                <a href="{{ url('/user') }}" class="friends-suggestions-list">
                    <div class="border-bottom position-relative">
                        <div class="float-left mb-0 mr-3">
                            <img src="{{asset('/assets/images/sections/airport.svg')}}" width="200" alt="" class="rounded-circle thumb-md">
                        </div>
                        <div class="suggestion-icon float-right mt-2 pt-1">
                            <i class="mdi mdi-arrow-left-bold-circle"></i>
                        </div>

                        <div class="desc">
                            <h4 class="font-14 mb-1 pt-2 text-dark">ادارة قسم الايرادات بالمطار</h4>
                            <p class="text-muted">Airport Managment</p>
                        </div>
                    </div>
                </a>
                @endif
                @if(Auth::user()->airport_id && !Auth::user()->airport_mng)
                <a href="{{ url('/user') }}" class="friends-suggestions-list">
                    <div class="border-bottom position-relative">
                        <div class="float-left mb-0 mr-3">
                            <img src="{{asset('/assets/images/sections/airport.svg')}}" width="200" alt="" class="rounded-circle thumb-md">
                        </div>
                        <div class="suggestion-icon float-right mt-2 pt-1">
                            <i class="mdi mdi-arrow-left-bold-circle"></i>
                        </div>

                        <div class="desc">
                            <h4 class="font-14 mb-1 pt-2 text-dark">مستخدم المطار</h4>
                            <p class="text-muted">Airport User</p>
                        </div>
                    </div>
                </a>
                @endif
                <div class="mt-4">
                    <div class="text-center">
                        <form action="{{ url('/logout') }}" id="logout-form" method="post">
                            @csrf
                        </form>
                        <a href="#" onclick="$('#logout-form').submit()" class="waves-effect">
                            <i class="mdi mdi-power"></i> <span> تسجيل الخروج </span>
                        </a>
                    </div>
                </div>


            </div>
        </div>

    </div>
</div>
@endsection