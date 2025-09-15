@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', 'ضرائب مغادرة الركاب')

@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">ضرائب مغادرة الركاب</a></li>
@endsection
@if(Auth::user()->airport_id)
@section('buttons')
<a href="{{ route('departure-bills.create') }}" class="btn btn-sm btn-success"><i class="mdi mdi-plus mx-2"></i>أضف جديد
</a>
@endsection
@endif
@section('content')
<div class="row" dir="rtl">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-light text-left">كشف حساب الفواتير</div>
                <div class="card-body">
                <form action="">
                        <div class="row">
                            <input type="hidden" name="filter" value="1">
                            <div class="col-md-3">
                                <label for="">شركة الطيران</label>
                                <select name="flight_company_id" id="" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach ($flight_companies as $flight)
                                        <option {{request('flight_company_id') == $flight->id ? "selected" : ""}} value="{{$flight->id}}">{{$flight->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">الشهر</label>
                                    <input type="month" name="month" value="{{request('month')}}" id="" class="form-control">
                                </div>
                            </div>
                            @if (auth()->user()->permission == "mng")
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">المطار</label>
                                    <select name="airport_id" id="" class="select form-control select2">
                                        <option value=""></option>
                                        @foreach (\App\Models\Airport::select('id', 'name')->get() as $airport)
                                            <option {{request('airport_id') == $airport->id ? "selected" : ""}} value="{{$airport->id}}">{{$airport->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">رقم الضريبة</label>
                                    <input type="number" name="id" id="" value="{{request('id')}}" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                @if (request('filter'))
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="" class="text-light">-</label>
                                        <button class="btn btn-primary text-light btn-block">تصفية</button>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="" class="text-light">-</label>
                                        <a href="{{route('departure-bills.index', ['status_id' => 1])}}" class="btn btn-warning text-light btn-block">إزالة التصفية</a>
                                    </div>
                                </div>
                                @else
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="" class="text-light">-</label>
                                        <input type="hidden" name="status_id" value="{{request('status_id')}}">
                                        <button class="btn btn-primary text-light btn-block">تصفية</button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                </form>
                </div>
            </div>
        </div>
    <div class="col-12">
        <div class="card m-b-30">

            <div class="card-body table-responsive">
                    @if (request('status_id') != 4 && !request('in_airport'))
                        <form method="post" id="bills-form">
                    @endif
                    @if (request('in_airport'))
                        <form method="post" action="/departure-bills/to-mng" id="bills-form">
                    @endif
                        @csrf
                    <table class="table table-striped table-bordered  " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                @if ((request('in_airport')) || (Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2))
                                    <th>
                                        <input type="checkbox" name="select_all" id="select_all">
                                    </th>
                                @endif
                                <th>#</th>
                                <th>إشاري الفاتورة</th>
                                <th> تاريخ الفاتورة </th>
                                <th>المطار</th>
                                <th>شركة الطيران</th>
                                <th>اجمالي الفاتورة</th>
                                <th>الحالة</th>
                                <th>الإنشاء</th>
                                <th class="bg-secondary text-light">ملاحظات ادارة المطار</th>
                                <th class="bg-danger text-light">ملاحظات ادارة المصلحة</th>
                                <th>طلب تعديل من المصلحة</th>
                                <th>الإعدادات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bills as $bill)
                                <tr @if ($bill->change_request_notes)
                                    class="bg-light-warning"
                                @endif>
                                    @if ((request('in_airport')) || (Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2))
                                    <td><input type="checkbox" name="bills[]" value="{{ $bill->id }}" class="bill_check"
                                        id=""></td>
                                    @endif
                                    <td>{{$loop->index + 1}}</td>
                                    <td>{{$bill->id}}</td>
                                    <td>{{$bill->date}}</td>
                                    <td>{{$bill->airport ? $bill->airport->name : ""}}</td>
                                    <td>{{$bill->flightCompany ? $bill->flightCompany->name : ""}}</td>
                                    <td>{{$bill->total_amount}} د.ل</td>
                                    <td class="text-center">
                                        <span class="text-primary">
                                            @if ($bill->status_id == 1)
                                                تحت مراجعة   رئيس القسم بالمطار
                                                @elseif($bill->status_id == 2)
                                                    تحت مراجعة رئيس  القسم بالمصلحة
                                                @elseif($bill->status_id == 3)
                                                    تحت التعديل
                                                @elseif($bill->status_id == 4)
                                                    مكتملة
                                            @endif
                                        </span>
                                    </td>
                                    <td>{{date('Y-m-d', strtotime($bill->created_at))}}</td>
                                    <td>
                                        @if ($bill->airport_mng_notes)
                                            <custom-modal id="airport_mng_notes_{{$bill->id}}" type="danger" title=" طلب تعديل ">
                                                <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                                <div slot="body">
                                                    <p class="text-center">{{$bill->airport_mng_notes}}</p>
                                                </div>
                                            </custom-modal>
                                            @else 
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($bill->mng_notes)
                                            <custom-modal id="mng_notes_{{$bill->id}}" type="warning" title=" طلب تعديل ">
                                                <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                                <div slot="body">
                                                    <p class="text-center">{{$bill->mng_notes}}</p>
                                                </div>
                                            </custom-modal>
                                            @else 
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($bill->change_request_notes)
                                        <custom-modal id="change_request_notes_{{$bill->id}}" type="info" title=" طلب تعديل ">
                                            <a slot="btn"><i class="fa fa-info mx-1"></i></a>
                                            <div slot="body">
                                                <p class="text-center">{{$bill->change_request_notes}}</p>
                                            </div>
                                        </custom-modal>
                                        @else 
                                        -
                                        @endif
                                    </td>
                                    <td>
                                    <div class="btn-group">
                                            <a href="{{route('departure-bills.show', $bill->id)}}" class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                            @if ((!Auth::user()->mng && Auth::user()->airport_id && ($bill->status_id == 3 )) || request('in_airport'))
                                                <a href="{{route('departure-bills.edit', $bill->id)}}" class="btn btn-success"><i class="fa fa-edit"></i> </a>
                                            @endif
                                            <a href="/departure-bills/{{$bill->id}}/print" class="btn btn-secondary"><i class="fa fa-print"></i> </a>
                                            @if (Auth::user()->mng && request('status_id') == 4)
                                            <custom-modal id="edit_request_{{$bill->id}}" type="info" title="إنشاء طلب تعديل ">
                                                <a slot="btn"><i class="fa fa-arrow-up mx-1"></i></a>
                                                <div slot="body">
                                                    <form action="/departure-bills/{{$bill->id}}/change-request" method="POST">
                                                        @csrf
                                                        @method('POST')
                                                        <div class="form-group">
                                                            <label for="">يرجى كتابة سبب التعديل</label>
                                                            <textarea name="notes" id="" cols="30" rows="10" class="form-control"></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <button class="btn btn-block btn-info">إرسال الطلب</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </custom-modal>
                                            @endif
                                            @if (request('in_airport'))
                                                <custom-modal id="edit_request_{{$bill->id}}" type="danger" title="حذف الفاتورة">
                                                    <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                                    <div slot="body">
                                                        <div class="form-group">
                                                            <p class="text-center h4">
                                                                هل انت متأكد من الحذف ؟ 
                                                            </p>
                                                            <a href="/departure-bills/{{$bill->id}}/destroy" class="btn btn-danger btn-block">حذف</a>
                                                        </div>
                                                    </div>
                                                </custom-modal>
                                            @endif
                                            @if (request('status_id') == 3 && auth()->user()->airport_id && auth()->user()->airport_mng)
                                                <custom-modal id="edit_request_{{$bill->id}}" type="danger" title="حذف الفاتورة">
                                                    <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                                    <div slot="body">
                                                        <div class="form-group">
                                                            <p class="text-center h4">
                                                                هل انت متأكد من الحذف ؟ 
                                                            </p>
                                                            <a href="/departure-bills/{{$bill->id}}/destroy" class="btn btn-danger btn-block">حذف</a>
                                                        </div>
                                                    </div>
                                                </custom-modal>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    {{$bills->appends($_GET)->links()}}
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            @if ((Auth::user()->airport_mng && request('status_id') == 1) || (Auth::user()->mng && request('status_id') == 2))
                            <button type="button" class="btn btn-success"  data-target="#approve_bills" data-toggle="modal">الموافقة على الفواتير</button>
                            <button type="button" class="btn btn-danger" data-target="#reject_bills" data-toggle="modal"> رفض الفواتير </button>

                            <custom-modal id="approve_bills"  title="تأكيد  الموافقة على الفواتير">
                                <div slot="body">
                                    <p class="text-center font-weight-bold">سيتم الموافقة على الفواتير المحددة</p>
                                    <button type="button" class="btn btn-success btn-block" id="approve-bills" >الموافقة</button>
                                </div>
                            </custom-modal>
                            <custom-modal id="reject_bills"  title="تأكيد  الرفض على الفواتير">
                                <div slot="body">
                                    <label for="">يرجى توضيح سبب الرفض</label>
                                    <textarea name="notes"  cols="30" rows="10" class="form-control"></textarea>
                                    <button type="button" class="btn btn-danger btn-block" id="reject-bills" >رفض</button>
                                </div>
                            </custom-modal>
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="is_approve" id="is_approve_input">
                        <input type="hidden" name="is_reject" id="is_reject_input">
                        @if (request('in_airport'))
                            <button class="btn btn-success">إحالة</button>
                        @endif
                    @if (request("status_id") != 4)
                        </form>
                    @endif
            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->

@endsection

@section('scripts')
<script src="{{ asset('/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<!-- Buttons examples -->
<script src="{{ asset('/assets/plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/jszip.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/pdfmake.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/vfs_fonts.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.html5.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.print.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/buttons.colVis.min.js') }}"></script>
<!-- Responsive examples -->
<script src="{{ asset('/assets/plugins/datatables/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>

<!-- Datatable init js -->
<script src="{{ asset('/assets/pages/datatables.init.js') }}"></script>
<script>
    function approves() {
        if(confirm('هل انت متأكد من الموافقة ؟') == true) {
            document.getElementById('approves').submit();
        }
    }
</script>
<script>
    $(function() {
        $("#select_all").change(function() {
            if($(this).is(':checked')) {
                $('.bill_check').attr('checked', true)
            } else {
                $('.bill_check').attr('checked', false);
            }
        });


        $("#approve-bills").click(function() {
            $("#bills-form").attr('action', '/departure-bills-handler');
            $("#is_approve_input").val(1);
            $("#is_reject_input").val(0);
            $('#bills-form').submit();
        })

        $("#reject-bills").click(function() {
            $("#bills-form").attr('action', '/departure-bills-handler');
            $("#is_approve_input").val(0);
            $("#is_reject_input").val(1);
            $('#bills-form').submit();
        })
    });
</script>
@endsection