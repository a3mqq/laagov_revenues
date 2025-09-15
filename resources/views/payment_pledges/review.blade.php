@extends(Auth::user()->mng ? 'layouts.app' : 'layouts.user_app')

@section('title', ' تعهدات دفع رسوم قيد المراجعة')
@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);"> تعهدات دفع رسوم قيد المراجعة</a></li>
@endsection
@section('content')
<div class="row" dir="rtl">
    {{-- <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('bills.statement') }}" class="row" method="GET" target="_blank">
                    <input type="hidden" name="landscape" value="1">
                    @if(Auth::user()->permission == "mng")
                    <div class="col-lg-3 form-group">
                        <label for="airport_id">المطار</label>
                        <select class="form-control select3" name="airport_id" id="airport_id">
                            @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">{{ $airport->name }} - {{ $airport->code }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-lg-3 form-group">
                        <label for="flight_company_id">شركة الطيران</label>
                        <select class="form-control select3" name="flight_company_id" id="flight_company_id">
                            @foreach ($flight_companies as $flightCompany)
                            <option value="{{ $flightCompany->id }}">{{ $flightCompany->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <custom-input name_ar="مـــن تاريخ" type="date" value="{{ old('from_date') }}" name="from_date" required />
                    </div>
                    <div class="col-lg-3">
                        <custom-input name_ar="الـــى تاريخ" type="date" value="{{ old('to_date',date('Y-m-d')) }}" name="to_date" required />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm" type="submit">إنشاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
    <div class="col-12">
        <div class="card m-b-30">

            <div class="card-body table-responsive">
                <form action="{{route('payment.approves')}}" method="post" id="approves">
                    @csrf
                    @method('post')
                    <table class="table table-striped table-bordered  " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                @if ((auth()->user()->airport_mng || auth()->user()->mng) && request('review'))
                                <td>
                                    -
                                </td>
                                @endif
                                <th>#</th>
                                <th>الإنشاء</th>
                                <th>الحالة</th>
                                    <th>الإعدادات</th>
                            </tr>
                        </thead>
                        <tbody>
    
                            @foreach($bills as $bill)
                            <tr>
                                @if ((auth()->user()->airport_mng || auth()->user()->mng) && request('review'))
                                    <td>
                                        <input type="checkbox" name="bills[]" value="{{$bill->id}}">
                                    </td>
                                @endif
                                <td>{{$loop->iteration}}</td>
                                <td>{{$bill->created_at}}</td>
                                <td class="text-center">
                                    <span class="text-primary">
                                        @if ($bill->status_id == 1)
                                            تحت مراجعة رئيس القسم بالمطار
                                            @elseif($bill->status_id == 2)
                                                تحت مراجعة رئيس القسم بالمصلحة  
                                            @elseif($bill->status_id == 3)
                                                تحت التعديل
                                            @elseif($bill->status_id == 4)
                                                مكتملة
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('bills.show', $bill->id)}} " class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                        <custom-modal id="ok_branch_{{ $bill->id }}" type="success" title="تأكيد موافقة  رقم : {{ $bill->id }}">
                                            <a slot="btn"><i class="fa fa-check mx-1"></i></a>
                                            <div slot="body">
                                                <a href={{route('bills.approve', $bill->id)}} class="btn btn-success btn-block">مـــوافقة</a>
                                            </div>
                                        </custom-modal>
                                        <custom-modal id="reject_branch_{{ $bill->id }}" type="danger" title="تأكيد رفض  رقم : {{ $bill->id }}">
                                            <a slot="btn"><i class="fa fa-times mx-1"></i></a>
                                            <div slot="body">
                                                <div class="form-group">
                                                    <form action="{{route('bills.reject', $bill->id)}}" method="post">
                                                        @method('POST')
                                                        @csrf
                                                        <label for="">يرجى توضيح سبب الرفض</label>
                                                        <textarea required name="note" class="form-control mb-3" dir="rtl" rows="10" cols="10">
                                    
                                                        </textarea>
                                                        <button class="btn btn-danger btn-block">رفض</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </custom-modal>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    {{$bills->appends($_GET)->links()}}
                    @if (auth()->user()->mng && request('review'))
                    <button class="btn btn-primary" onclick="approves()">الموافقة على الفواتير</button>
                    @endif
                    @if (auth()->user()->airport_mng && request('review'))
                    <button class="btn btn-primary" onclick="approves()"> الاحالة الى  المصلحة </button>
                    @endif
                </form>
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
<script src="{{ asset('/js/app.js') }}"></script>
<script>
    function approves() {
        if(confirm('هل انت متأكد من الموافقة ؟') == true) {
            document.getElementById('approves').submit();
        }
    }
</script>
@endsection