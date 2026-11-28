@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">التعليقات</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">التعليقات</li>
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
                        <th>المقال</th>

                        <th>الاسم</th>
                        <th>الايميل</th>
                        <th>التعليق</th>
						<th>ألتحكم</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rows as$key=> $row)
                        <tr>
<td>{{++$key}}</td>
                            <td>
                              {{$row['blogs']['title']??''}}
                            </td>
                            <td>
                                {{$row['name']??''}}
                            </td>
                            <td>
                               {{$row['email']??''}}
                            </td>
                            <td>
                             {{$row['comment']}}
                            </td>
							<td>
							 <form action="{{ route('blogcomments.destroy', $row->id) }}"
                                                            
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

