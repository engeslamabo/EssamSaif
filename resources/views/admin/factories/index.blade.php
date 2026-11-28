@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">

                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">Static Equipment </li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header p-2">

                            </div><!-- /.card-header -->
                            <div class="card-body">
                                <div class="tab-content">


                                    <div class="active tab-pane" id="settings">
                                        <form action=" @if (isset($row)) {{route($route_pref.'.update',$row['id'])}} @else{{route($route_pref.'.store')}} @endif" method="post" enctype="multipart/form-data">
                                            @csrf
                                            @if(isset($row))
                                                <input type="hidden" name="_method" value="PUT">
                                            @endif
                                            @include('admin.'.$route_pref.'.form')
                                        </form>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <!-- /.card -->
                    </div>

                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
    </div>
@endsection
@section('js')

    <script>
        $('[data-mask]').inputmask()

    </script>

    <script>
        let images_new = $('#images_new');
        let resumable_file_new = new Resumable({
            target: '{{ route('files.upload.large') }}',
            chunkSize:1024*1024,
            query:{_token:'{{ csrf_token() }}'} ,// CSRF token
            // fileType: ["jpg", "jpeg", "png",
            //     "webp"],
            headers: {
                'Accept' : 'application/json'
            },

            testChunks: false,
            throttleProgressCallbacks: 1,
        });

        resumable_file_new.assignBrowse(images_new[0]);

        resumable_file_new.on('fileAdded', function (file) { // trigger when file picked

            var   text=file.fileName
            var split=text.split(/[\s.]+/)
            const last = split[split.length - 1]
            var array= ["jpg", "jpeg", "png",
                "webp"]
            // if(array.includes(last)) {

            $('.progress_new').css("height", '25px')
            $('.save_form').prop('disabled', true);
            showProgress_new();
            progress_new.find('.progress-bar').removeClass('bg-success');
            resumable_file_new.upload() // to actually start uploading.

        });

        resumable_file_new.on('fileProgress', function (file) { // trigger when file progress update
            $('.save_form').prop('disabled', true);

            updateProgress_new(Math.floor(file.progress() * 100));
        });


        resumable_file_new.on('fileSuccess', function (file, response) { // trigger when file upload complete
            response = JSON.parse(response)
            console.log(response)
            $('.save_form').prop('disabled', false);
            progress.find('.progress-bar').addClass('bg-success');

            //



            var file='<img title="'+response.name+'" src="'+response.file+'"  style="margin: 5px;width: 100px"> '


            var item='<div class="col-3 single_image_upload"  > ' +
                ' <input type="hidden" name="about_images[]" value="'+response.id+'"  >'+
                '<span class="btn" onclick="remove_image($(this),'+response.id+')"> ' +
                '- ' +
                '</span> ' +file+
                '</div>';
            $("#images_vue_new").append(item)

            // $('.card-footer').show();
        });

        resumable_file_new.on('fileError', function (file, response) { // trigger when there is any error
            console.log(response)
            alert('file uploading error.')
            updateProgress_new(0);
        });


        let progress_new = $('.progress_new');
        function showProgress_new() {

            progress_new.find('.progress-bar').css('width', '0%');
            progress_new.find('.progress-bar').html('0%');
            progress_new.find('.progress-bar').removeClass('bg-success');
            progress_new.show();
        }

        function updateProgress_new(value) {

            progress_new.find('.progress-bar').css('width', `${value}%`)
            progress_new.find('.progress-bar').html(`${value}%`)
        }

        function hideProgress_new() {
            progress_new.hide();
        }


    </script>


@endsection
