@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">دراسات الحالة</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">دراسات الحالة</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card-header">
                    <a href="{{ route($route_pref.'.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> اضافة </a>
                </div>

                <div class="card-body">
                    <table id="example1" class="table datatable table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>الصورة</th>
                                <th>العنوان</th>
                                <th>المجال</th>
                                <th>النوع</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td>
                                        <img width="100px" src="{{ getfile($row['image']) }}">
                                    </td>
                                    <td>{{ $row['title'] ?? '' }}</td>
                                    <td>{{ $row['domain_name'] ?? '' }}</td>
                                    <td>
                                        @if($row['is_illustrative'])
                                            <span class="badge badge-warning">نموذج توضيحي</span>
                                        @else
                                            <span class="badge badge-success">مشروع فعلي</span>
                                        @endif
                                    </td>
                                    <td>
                                        @include("include.buttons")
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection