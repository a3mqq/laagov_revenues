@extends('layouts.app')
@section('title', 'النسخات الإحتياطية')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="javascript:void(0);">النسخات الإحتياطية</a></li>
@endsection
@section('buttons')
<div class="btn-group" dir="rtl">
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#create_backup">إنشاء نسخ إحتياطي</button>
</div>
@endsection
@section('content')
<custom-modal id="create_backup" without-button type="success" title="إنشاء نسخ إحتياطي جديد">
    <a slot="btn"><i class="mdi mdi-plus mx-2"></i>أضف
        جديد</a>
    <div slot="body">
        <form action="{{route('backups.store')}}" method="POST">
            @csrf
            <button class="btn btn-success btn-block" type="submit">تأكيد</button>
        </form>
    </div>
</custom-modal>
<div class="row" dir="rtl">
    <div class="col-12">
        <div class="card m-b-30">

            <div class="card-body table-responsive">
                <table id="datatable-buttons" class="table table-striped table-bordered nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الملف</th>
                            <th>الإنشاء</th>
                            <th>الإعدادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backups as $backup)
                        <tr>
                            <td>{{$backup->id}}</td>
                            <td>{{$backup->path}}</td>
                            <td>
                                {{ $backup->created_at }}
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{route('backups.download',['backup'=>$backup])}}" class="btn btn-success"><i class="fa fa-download"></i></a>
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