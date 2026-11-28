@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">لبات الوظائف</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">طلبات الوظائف</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">



                <div class="card-body">
                    <table id="example1" class="table datatable table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>
                                #
                            </th>
                            <th>الاسم</th>
                            <th>
                                الوظيفة
                            </th>
                            <th>
                                الملف
                            </th>
							<th>التحكم</th>



                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rows as $key=> $row)
                            <tr>
                                <td>
                                    {{++$key}}
                                </td>


                                <td>
                                    {{$row['name']??''}}
                                </td>
                                <td>
                                    {{$row['jobs']['title']??''}}
                                </td>
                                <td>
                                    <a class="btn btn-success" download href="{{getfile($row['file_id'])}}">
                                        <i class="fa fa-file"></i>
                                    </a>
                                </td>
								<td>
									<form action="{{ route('requetjobs.destroy', $row->id) }}"

																method="post">
																@method('delete')
																@csrf
																<button type="submit" class="dropdown-item">delete</button>
									</form>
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

