@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">القطاعات (Industries)</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">القطاعات</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card-header">
                    <a href="{{ route($route_pref.'.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة قطاع</a>
                </div>

                <div class="card-body">
                    <table id="example1" class="table datatable table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>الأيقونة</th>
                                <th>اسم القطاع</th>
                                <th>الترتيب</th>
                                <th>التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td><i class="{{ $row->icon }} fa-lg"></i></td>
                                    <td>{{ $row->title ?? '' }}</td>
                                    <td>{{ $row->sort_order }}</td>
                                    <td>@include("include.buttons")</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection