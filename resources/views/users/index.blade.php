@extends('layouts.app')
@section('title', 'إدارة مستخدمي النظام')
@section('styles')
<!-- DataTables -->
<link href="{{ asset('/assets/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('/assets/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

<!-- Responsive datatable examples -->
<link href="{{ asset('/assets/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">الإعدادات</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0);">إدارة مستخدمي النظام</a></li>
@endsection
@section('buttons')
<a class="btn btn-sm btn-success" href="{{route('users.create')}}"><i class="mdi mdi-plus mx-2"></i>أضف جديد
</a>
@endsection
@section('content')
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">

            <div class="card-body table-responsive">
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الإشاري</th>
                            <th>الاسم</th>
                            <th> المطار</th>
                            <th>البريد الإلكتروني</th>
                            <th>الصلاحيات</th>
                            <th>الإنشاء</th>
                            <th>الإعدادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$user->id}}</td>
                            <td>{{$user->name}}</td>
                            <td class="small"><span class="small">{{$user->airport ? $user->airport->name : "-"}}</span></td>
                            <td>{{$user->email}}</td>
                            <td>
                                @if ($user->permission == "mng" || $user->permission == "mng_user")
                                رئيس قسم الايرادات بالمصلحة 
                                @elseif($user->permission == "airport_mng")
                                رئيس قسم الايرادات بالمطار 
                                @elseif($user->permission == "airport_user")
                                موظف بالمطار 
                                @endif
                            </td>
                            <td>
                                @if($user->created_at)
                                <custom-date date="{{$user->created_at}}" />
                                @else
                                <custom-date date="{{$user->create_date}}" />
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" dir="ltr">
                                    <custom-modal id="delete_branch_{{$user->id}}" type="danger" title="تأكيد حذف المستخدم : {{$user->name}}">
                                        <a slot="btn"><i class="fa fa-trash mx-1"></i></a>
                                        <div slot="body">
                                            <form action="{{route('users.destroy',['user'=>$user->id])}}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block">حذف</button>
                                            </form>
                                        </div>
                                    </custom-modal>
                                    <a href="{{route('users.edit',['user'=>$user->id])}}" class="btn btn-info mx-1"><i class="fa fa-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>



                </table>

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
@endsection