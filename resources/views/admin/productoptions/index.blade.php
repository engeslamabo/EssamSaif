@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">اضافات المنتجات</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">اضافات المنتجات</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

                <div class="card-header">
                    <a href="{{route($route_pref.'.create')}}" class="btn btn-primary"><i class="fas fa-plus"></i> اضافة </a>
                </div>

                <div class="card-body">
                    <table id="example1" class="table datatable table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>الصورة</th>

                            <th>الاسم</th>
                            <th>
                                القيمة
                            </th>
                            <th>المنتج</th>
                            <th>التحكم</th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rows as $row)
                            <tr>

                                <td>
                                    <img width="100px" src="{{getfile($row['image'])}}">
                                </td>
                                <td>
                                    {{$row['title']??''}}
                                </td>
                                <td>
                                    {{$row['value']??''}}
                                </td>
                                <td>
                                    {{$row['products']['title']??'--'}}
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

