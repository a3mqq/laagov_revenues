<li>
    <a href="{{ route('home') }}" class="waves-effect">
        <i class="icon-accelerator"></i> <span> الرئيسية </span>
    </a>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-office-building"></i><span> شركات الطيران
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('flight_companies.create') }}"> إضافة شركة طيران</a></li>
        <li><a href="{{ route('flight_companies.create', ['is_services' => 1]) }}"> إضافة شركة خدمية</a></li>
        <li><a href="{{ route('flight_companies.index') }}">عرض شركات الطيران</a></li>
        <li><a href="{{ route('flight_companies.index', ['is_services' => 1]) }}">عرض كل الشركات الخدمية </a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-office-building"></i><span> شركات المصنعة
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('airplane_manufacturers.create') }}">إضافة شركة مصنعة</a></li>
        <li><a href="{{ route('airplane_manufacturers.index') }}">عرض شركات المصنعة</a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-airplane-takeoff"></i><span> الطائرات
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('airplanes.create') }}">إضافة طائرة</a></li>
        <li><a href="{{ route('airplanes.index') }}">عرض كل الطائرات</a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-layers"></i><span> طراز الطائرات
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('airplane_models.create') }}">إضافة طراز طائرة</a></li>
        <li><a href="{{ route('airplane_models.index') }}">عرض طراز الطائرات</a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-layers"></i><span> تصنيف طراز الطائرة
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('model_types.create') }}">إضافة تصنيف طراز طائرة</a></li>
        <li><a href="{{ route('model_types.index') }}">عرض تصنيف طراز الطائرة</a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-square-inc-cash"></i><span> إيصالات الإيداع
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">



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
            $bills_all = $query_bills_all->where('type', 'deposit')->count();
    
    @endphp

        <li><a href="{{ route('deposit_receipts.index', ['status_id' => 3]) }}">عرض الايصالات التي تحتاج تعديل  <span class="badge badge-danger bg-danger badge-sm" style="font-size: 10px !important">{{$bills_editing}}</span></a></li>
        <li><a href="{{ route('deposit_receipts.index') }}">عرض كل الايصالات <span class="badge badge-danger bg-danger badge-sm" style="font-size: 10px !important">{{$bills_all}}</span> </a></li>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-hand-saw"></i><span> التعهدات بدفع الرسوم
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
            <ul class="submenu">
                @php
                    $status_1 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 1)->where('to_mng', 1)->count();
                    $status_2 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 2)->count();
                    $status_3 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 3)->count();
                    $status_4 = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 4)->whereNotNull('invoice_id')->count();
                    $status_pending = \App\Models\LandingBill::where('type', 'payment')->where('status_id', 4)->whereNull('invoice_id')->count();
                @endphp
                <li><a href="{{ route('payment_pledges.index', ['status_id' => 1]) }}"> تحت مراجعة  رئيس القسم <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span></a>
                <li><a href="{{ route('payment_pledges.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span> </a>
                <li><a href="{{ route('payment_pledges.index', ['status_id' => 3]) }}"> تحت التعديل <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span>  </a>
                <li><a href="{{ route('payment_pledges.index', ['status_id' => 4, 'pending' => 1]) }}"> قيد الإجراء  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_pending}}</span>  </a>
                <li><a href="{{ route('payment_pledges.index', ['status_id' => 4]) }}"> مكتملة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span>  </a>
                    <li><a href="{{ route('bills.create_invoice', ['type' => 'payment']) }}">إنشاء قائمة حساب </a>
        </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-cash-marker"></i><span> فواتير الهبوط
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
            <ul class="submenu">
                @php
                    $status_1 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 1)->where('to_mng', 1)->count();
                    $status_2 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 2)->count();
                    $status_3 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 3)->count();
                    $pending_status = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 4)->whereNotNull('invoice_id')->count();
                    $status_4 = \App\Models\LandingBill::where('type', 'bill')->where('status_id', 4)->whereNull('invoice_id')->count();
                @endphp
                <li><a href="{{ route('bills.index', ['status_id' => 1]) }}"> تحت مراجعة رئيس القسم   <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span>  </a>
                <li><a href="{{ route('bills.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span></a>
                <li><a href="{{ route('bills.index', ['status_id' => 3]) }}"> تحت التعديل  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span> </a>
                <li><a href="{{ route('bills.index', ['status_id' => 4, 'pending' => 1]) }}"> قيد الإجراء  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$pending_status}}</span> </a>
                    <li><a href="{{ route('bills.index', ['status_id' => 4]) }}"> مكتملة  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span> </a>
                <li><a href="{{ route('bills.create_invoice', ['type' => 'bill']) }}">إنشاء قائمة حساب </a>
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
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-cash-marker"></i><span> ضرائب مغادرة الركاب
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        @php
            $status_1 = \App\Models\departureBill::where('status_id', 1)->where('to_mng', 1)->count();
            $status_2 = \App\Models\departureBill::where('status_id', 2)->count();
            $status_3 = \App\Models\departureBill::where('status_id', 3)->count();
            $status_4 = \App\Models\departureBill::where('status_id', 4)->count();
        @endphp
        <li><a href="{{ route('departure-bills.index', ['status_id' => 1]) }}"> تحت مراجعة رئيس القسم  <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_1}}</span></a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 2]) }}"> تحت مراجعة  المصلحة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_2}}</span> </a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 3]) }}"> تحت التعديل <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_3}}</span></a>
        <li><a href="{{ route('departure-bills.index', ['status_id' => 4]) }}"> مكتملة <span class="badge badge-danger badge-sm " style="font-size: 10px !important">{{$status_4}}</span></a>
    </ul>
</li>
<li>
    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-account-circle"></i><span> مستخدمي النظام
            <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span> </span></a>
    <ul class="submenu">
        <li><a href="{{ route('users.create') }}">إضافة مستخدم جديد</a></li>
        <li><a href="{{ route('users.index') }}">عرض مستخدمي النظام</a></li>
    </ul>
</li>

<li>
    <a href="{{ route('backups.index') }}" class="waves-effect">
        <i class="mdi mdi-database"></i> <span> النسخ الإحتياطي </span>
    </a>
</li>
<li>
    <a href="{{route('settings')}}" class="waves-effect">
        <i class="mdi mdi-cash"></i> <span>أسعار الصرف</span>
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
