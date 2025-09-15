<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{config("global.name")}} - @yield("title")</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">
    <link href="{{ asset('css/app.css?v='.$version) }}" rel="stylesheet">
    <link href="{{asset('/assets/css/style-a4.css')}}" rel="stylesheet" type="text/css">
    <style>
        @page {
            size: A4
        }
    </style>
    @if(request()->input('landscape') && !isset($none_landscape))
    <style>
        @media print {
            @page {
                size: landscape
            }
        }
    </style>
    @endif



</head>

<body class="A4 @if(request('landscape') && !isset($none_landscape)) landscape @endif" onload="window.print()">

    @if (!isset($inv_page))
    <section class="sheet padding-5mm" dir="rtl" id="app">
        <div style="border: 1px solid #aaaa;padding: 21px;width: 100%;height: 100%;">
            @if(!isset($without_logo))
            <div style="position: absolute;
            display: flex;
            align-items: center;
            height: 76px;">
                <img src="{{asset('/assets/images/logo-primary.svg')}}" width="200" />
            </div>
            <div class="">
                <h5 class="text-center  h5" style="font-weight: bold;">دولة ليبيا</h5>
                <h5 class="text-center h5" style="font-weight: bold;">وزارة المواصلات</h5>
                <h5 class="text-center h5" style="font-weight: bold;">مصلحة المطارات </h5>
            </div>
            @endif
            @yield("header")
    
            <hr>
            @yield("content")
        </div>
    </section>
    @endif
    <script src="{{ asset('js/app.js?v='.$version) }}" defer></script>

</body>

</html>