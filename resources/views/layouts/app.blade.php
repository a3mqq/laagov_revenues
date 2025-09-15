<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>{{ config('global.name') }} - @yield("title")</title>
    <meta content="MENASA ERP System By Menasa Company" name="description" />
    <meta content="Themesdesign" name="author" />
    <link rel="shortcut icon" href="{{ asset('/assets/images/menasa-favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <link href="{{ asset('css/app.css?v='.$version) }}" rel="stylesheet">
    <link href="{{ asset('/assets/css/bootstrap.min.css?v='.$version) }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('/assets/css/metismenu.min.css?v='.$version) }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('/assets/css/icons.css?v='.$version) }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    @yield('styles')
    <link href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css?v='.$version) }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('/assets/css/select2.min.css?v='.$version) }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.min.css" integrity="sha512-zrPsLVYkdDha4rbMGgk9892aIBPeXti7W77FwOuOBV85bhRYi9Gh+gK+GWJzrUnaCiIEm7YfXOxW8rzYyTuI1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{ asset('/assets/css/style.css?v='.$version) }}" rel="stylesheet" type="text/css">
    @include('layouts.customize')

    @if (request()->cookie('ast'))
    <meta name="ast" content="{{ request()->cookie('ast') }}" />
    @else
    <script>
        document.getElementById('logout-form').submit();
    </script>
    @endif

</head>

<body>
    <!-- Begin page -->
    <div id="wrapper">

        <!-- Top Bar Start -->
        <div class="topbar">

            <!-- LOGO -->
            <div class="topbar-left topbar-bg">
                <a href="{{ url('/sections') }}" class="logo">
                    <span class="logo-light">
                        <!-- <img src="{{ config('global.logo') }}" alt="" width="140" /> -->
                        <img src="{{ asset('/assets/images/logo-white.svg') }}" width="140" />
                    </span>
                    <span class="logo-sm">
                        <img src="{{ asset('/assets/images/icon.svg') }}" width="40" />
                    </span>
                </a>
            </div>
            <nav class="navbar-custom">
                <ul class="navbar-right list-inline float-right mb-0">
                    <li class="dropdown notification-list list-inline-item d-none d-md-inline-block">
                        <a class="nav-link waves-effect" href="#" id="btn-fullscreen">
                            <i class="mdi mdi-arrow-expand-all noti-icon"></i>
                        </a>
                    </li>
                    <li class="dropdown notification-list list-inline-item">
                        <div class="dropdown notification-list nav-pro-img">
                            <a class="dropdown-toggle nav-link arrow-none nav-user" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <i class="mdi mdi-account-circle" style="font-size: 20px !important;"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">

                                <a class="dropdown-item d-block" href="/change-password"><i class="mdi mdi-settings"></i>تغيير كلمة السر</a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ url('/logout') }}" method="post">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit"><i class="mdi mdi-power text-danger"></i> تسجيل الخروج</button>
                                </form>
                            </div>
                        </div>
                    </li>
                </ul>
                <ul class="list-inline menu-left mb-0">
                    <li class="float-left">
                        <button class="button-menu-mobile open-left waves-effect">
                            <i class="mdi mdi-menu"></i>
                        </button>
                    </li>
                </ul>
            </nav>
        </div>
        <!-- Top Bar End -->
        <!-- ========== Left Sidebar Start ========== -->
        <div class="left side-menu">
            <div class="slimscroll-menu" id="remove-scroll">
                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu" id="side-menu">
                        @include('layouts.menus.main_menu')
                    </ul>
                </div>
                <!-- Sidebar -->
                <div class="clearfix"></div>
            </div>
            <!-- Sidebar -left -->
        </div>
        <!-- Left Sidebar End -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="page-title-box">
                        <div class="row align-items-center">
                            <div class="col-lg-8" dir="ltr">
                                <ol class="breadcrumb float-left ">
                                    <li class="breadcrumb-item btn-group" dir="rtl">
                                        @yield("buttons")
                                    </li>
                                    @yield("breadcrumb")

                                    <li class="breadcrumb-item"><a href="javascript:void(0);">لوحة التحكم</a></li>

                                </ol>
                            </div>
                            <div class="col-lg-4 ">
                                <h4 class="page-title text-left">@yield("title")</h4>
                            </div>


                        </div>
                        <!-- end row -->
                    </div>
                    <!-- end page-title -->
                    <div id="app">
                        <div class="my-2"> @include('layouts.messages')</div>
                        @yield("content")
                    </div>

                </div>
                <!-- container-fluid -->

            </div>
            <!-- content -->

            <footer class="footer">
                جميع الحقوق محفوظة © {{ date('Y') }} | {{ config('global.name') }}
            </footer>

        </div>
        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->
    <!-- jQuery  -->
    <script src="{{ asset('/assets/js/jquery.min.js?v='.$version) }}"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script src="{{ asset('/assets/js/bootstrap.bundle.min.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/js/metismenu.min.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/js/select2.min.js?v='.$version) }}"></script>

    <script src="{{ asset('/assets/js/jquery.slimscroll.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/js/waves.min.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/js/morris.min.js?v='.$version) }}"></script>
    <script src="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/pages/dashboard.init.js?v='.$version) }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/print-js/1.6.0/print.min.js" integrity="sha512-16cHhHqb1CbkfAWbdF/jgyb/FDZ3SdQacXG8vaOauQrHhpklfptATwMFAc35Cd62CQVN40KDTYo9TIsQhDtMFg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- App js -->
    <script src="{{ asset('/assets/js/select2.js?v='.$version) }}"></script>
    <script src="{{ asset('/assets/js/app.js?v='.$version) }}"></script>
    @yield('scripts')
    <!-- Scripts -->
    <script src="{{ asset('js/app.js?v='.$version) }}" defer></script>
</body>

</html>