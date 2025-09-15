<li>
    <a class="badge bg-light text-primary m-2">
        {{ auth()->user()->airport ? auth()->user()->airport->name : '' }}
    </a>
</li>
<li>
    <a href="{{ route('user.index') }}" class="waves-effect">
        <i class="icon-accelerator"></i> <span> الرئيسية </span>
    </a>
</li>

<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-airplane"></i><span> الطائرات
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('airports.add_airplanes_show') }}">إضافة طائرة</a></li>
        <li><a href="{{ route('airports.airplanes_index') }}">عرض كل الطائرات</a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-hospital-building"></i><span> شركات الطيران
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('airports.add_flight_companies_show') }}">إضافة شركة طيران</a></li>
        <li><a href="{{ route('airports.add_flight_companies_show', ['is_services' => 1]) }}">إضافة شركة خدمية</a></li>
        <li><a href="{{ route('airports.flight_companies_index') }}">عرض كل شركات الطيران</a></li>
        <li><a href="{{ route('airports.flight_companies_index', ['is_services' => 1]) }}">عرض كل الشركات الخدمية </a>
        </li>
    </ul>
</li>

@php
    
    $airports = Auth::user()->mng ?  App\Models\Airport::select('id', 'name')->get() : [];
        $query_flight_companies = App\Models\Airport::query();
        if (Auth::user()->airport_id) {
            $query_flight_companies->with(['flight_companies' => function ($q) {
                $q->select('flight_companies.id', 'flight_companies.name');
                $q->where('flight_companies.is_services', 1);
            }])->find(Auth::user()->airport_id);
        }

        $flight_companies = $query_flight_companies->first()->flight_companies;
        $query_bills = App\Models\LandingBill::query();
        if(auth()->user()->airport_id) {
            $query_bills->where('airport_id', auth()->user()->airport_id);
        }
        $bills_editing = $query_bills->where('type', 'deposit')->where('status_id', 3)->count();



        $query_bills_all = App\Models\LandingBill::query();
        if(auth()->user()->airport_id) {
            $query_bills_all->where('airport_id', auth()->user()->airport_id);
        }
        $bills_all = $query_bills_all->where('type', 'deposit')->count();

@endphp

<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-square-inc-cash"></i><span> إيصالات الإيداع
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('deposit_receipts.create') }}">إضافة إيصال إيداع </a></li>
        <li><a href="{{ route('deposit_receipts.index', ['status_id' => 3] ) }}">عرض التي تحتاج تعديل   <span class="mr-2 badge badge-danger badge-sm " style="font-size: 10px !important">{{$bills_editing}}</span>   </a></li>
        <li><a href="{{ route('deposit_receipts.index') }}">عرض كل الايصالات  <span class="mr-2 badge badge-danger badge-sm " style="font-size: 10px !important">{{$bills_all}}</span> </a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-hand-saw"></i><span> التعهدات بدفع الرسوم
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        @php
            $status_airport_1 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
            $status_1 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
            $status_2 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
            $status_3 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
            $status_4 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 4)->whereNotNull('invoice_id')->where('airport_id', auth()->user()->airport_id)->count();
            $status_pending = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 4)->whereNull('invoice_id')->where('airport_id', auth()->user()->airport_id)->count();
        @endphp
        <li><a href="{{ route('payment_pledges.create') }}">إضافة تعهد</a>
        <li><a href="{{route('payment_pledges.index', ['status_id' => 1, 'in_airport' => 1])}}">التعهدات المعدة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_airport_1}}</span></a></li>
        <li><a href="{{ route('payment_pledges.index', ['status_id' => 1]) }}"> تحت مراجعة  رئيس القسم <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span></a>
        <li><a href="{{ route('payment_pledges.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span> </a>
        <li><a href="{{ route('payment_pledges.index', ['status_id' => 3]) }}"> تحت التعديل <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span>  </a>
        <li><a href="{{ route('payment_pledges.index', ['status_id' => 4, 'pending' => 1]) }}"> قيد الإجراء  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_pending}}</span>  </a>
            <li><a href="{{ route('payment_pledges.index', ['status_id' => 4]) }}"> مكتملة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span>  </a>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-cash-marker"></i><span> فواتير الهبوط
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        @php
            $status_airport_1 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
            $status_1 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
            $status_2 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
            $status_3 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
            $status_4 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 4)->whereNotNull('invoice_id')->where('airport_id', auth()->user()->airport_id)->count();
            $status_pending = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 4)->where('invoice_id', null)->where('airport_id', auth()->user()->airport_id)->count();
        @endphp
        <li><a href="{{ route('bills.create') }}">إضافة فاتورة</a>
        <li><a href="{{route('bills.index', ['status_id' => 1, 'in_airport' => 1])}}">الفواتير المعدة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_airport_1}}</span> </a></li>
        <li><a href="{{ route('bills.index', ['status_id' => 1]) }}"> تحت مراجعة رئيس القسم   <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span>  </a>
        <li><a href="{{ route('bills.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span></a>
        <li><a href="{{ route('bills.index', ['status_id' => 3]) }}"> تحت التعديل  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span> </a>
        <li><a href="{{ route('bills.index', ['status_id' => 4, 'pending' => 1]) }}"> قيد الاجراء  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_pending}}</span> </a>
            <li><a href="{{ route('bills.index', ['status_id' => 4]) }}"> مكتملة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span> </a>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-cash-marker"></i><span> ضرائب مغادرة الركاب
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        @php
            $status_airport_1 = \App\Models\departureBill::where('status_id', 1)->where('to_mng', 0)->where('airport_id', auth()->user()->airport_id)->count();
            $status_1 = \App\Models\departureBill::where('status_id', 1)->where('to_mng', 1)->where('airport_id', auth()->user()->airport_id)->count();
            $status_2 = \App\Models\departureBill::where('status_id', 2)->where('airport_id', auth()->user()->airport_id)->count();
            $status_3 = \App\Models\departureBill::where('status_id', 3)->where('airport_id', auth()->user()->airport_id)->count();
            $status_4 = \App\Models\departureBill::where('status_id', 4)->where('airport_id', auth()->user()->airport_id)->count();
        @endphp
        <li><a href="{{ route('departure-bills.create') }}">إضافة فاتورة</a>
        <li><a href="{{route('departure-bills.index', ['status_id' => 1, 'in_airport' => 1])}}">الفواتير المعدة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_airport_1}}</span> </a></li>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 1]) }}"> تحت مراجعة رئيس القسم  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span></a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span> </a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 3]) }}"> تحت التعديل <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span></a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 4]) }}"> مكتملة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span></a>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-cash-marker"></i><span> قوائم الحساب
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li>
            <a href="{{ route('invoices.index', ['type' => 1 ]) }}" class="waves-effect">
               <span>فواتير الهبوط</span>
            </a>
        </li>
        <li>
            <a href="{{ route('invoices.index', ['type' => 2]) }}" class="waves-effect">
               <span> تعهدات بدفع رسوم </span>
            </a>
        </li>
    </ul>
</li>
</li>
<li>
    <a href="{{ route('airports.inbox.index') }}" class="waves-effect">
        <i class="icon-mail-open"></i> <span> البريد الوارد </span>
    </a>
</li>
<li>
    <form action="{{ url('/logout') }}" id="logout-form" method="post">
        @csrf

    </form>
    <a href="#" onclick="$('#logout-form').submit()" class="waves-effect">
        <i class="mdi mdi-power"></i> <span> تسجيل الخروج </span>
    </a>
</li>
