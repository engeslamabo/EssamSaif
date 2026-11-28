@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">اعدادات الموقع</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">اعدادت الموقع</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <form action=" @if (isset($row)) {{route($route_pref.'.update',$row['id'])}} @else{{route($route_pref.'.store')}} @endif" method="post" enctype="multipart/form-data">
                    @csrf
                    @if(isset($row))
                        <input type="hidden" name="_method" value="PUT">
                        @endif
                    <div class="row">
                        @foreach(all_lang() as $key=>$lang)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم الموقع باللغة {{$lang['native']}}</label>
                                <input required type="text" name="{{$key}}[name]" value="{{isset($row)?$row->getTranslationOrNew($key)->name:''}}" id="{{$key}}.name" class="form-control"
                                       placeholder="ادخل اسم الموقع بللغة {{$lang['native']}}">
                            </div>
                        </div>
                        @endforeach


                        <div class="col-md-6">
                            <div class="form-group">
                                <label> البريد الالكتروني</label>
                                <input type="email" name="email" value="{{$settings['email']??''}}" id="email" class="form-control" placeholder="ادخل البريد الالكتروني ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> الهاتف</label>
                                <input  name="phone" value="{{$settings['phone']??''}}" id="phone" class="form-control" placeholder="ادخل رقم الهاتف">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> هاتف المبيعات</label>
                                <input  name="sales" value="{{$settings['sales']??''}}" id="sales" class="form-control" placeholder="ادخل رقم هاتف المبيعات">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> رقم الواتس</label>
                                <input  name="whatsapp" value="{{$settings['whatsapp']??''}}" id="whatsapp" class="form-control" placeholder="ادخل رقم الواتس">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> الفيسبوك</label>
                                <input type="" name="facebook" value="{{$settings['facebook']??''}}"
                                       id="facebook" class="form-control" placeholder="ادخل صفحة الفيس">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> انستجرام</label>
                                <input type="" name="instagram" value="{{$settings['instagram']??''}}"
                                       id="instagram" class="form-control" placeholder="ادخل صفحة انستجرام">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> تويتر</label>
                                <input type="" name="twitter" value="{{$settings['twitter']??''}}"
                                       id="twitter" class="form-control" placeholder="ادخل صفحة تويتر ">
                            </div>
                        </div>
                            <div class="col-md-6">
                            <div class="form-group">
                                <label> بينترسيت</label>
                                <input type="" name="pintrex" value="{{$settings['pintrex']??''}}"
                                       id="pintrex" class="form-control" placeholder="ادخل صفحة بينترسيت ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> يوتيوب</label>
                                <input type="" name="youtube" value="{{$settings['youtube']??''}}"
                                       id="youtube" class="form-control" placeholder="ادخل صفحة يوتيوب ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> لينكد ان</label>
                                <input type="" name="linkein" value="{{$settings['linkein']??''}}"
                                       id="linkein" class="form-control" placeholder="ادخل صفحة لينكد ان ">
                            </div>
                        </div>
						<div class="row">
						<div class="col-md-3">
                            <div class="form-group">
                                <label> Projects</label>
                                <input name="projects" value="{{$settings['projects']??''}}" id="projects" class="form-control" placeholder="projects counter">
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="form-group">
                                <label> Clients</label>
                                <input name="clients" value="{{$settings['clients']??''}}" id="clients" class="form-control" placeholder="clients counter">
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="form-group">
                                <label> Users</label>
                                <input name="users" value="{{$settings['users']??''}}" id="users" class="form-control" placeholder="users counter">
                            </div>
                        </div>
						<div class="col-md-3">
                            <div class="form-group">
                                <label> Employees</label>
                                <input name="employees" value="{{$settings['employees']??''}}" id="employees" class="form-control" placeholder="employees counter">
                            </div>
                        </div>
						</div>
                        <div class="col-12">
                            <label for="inputName" class="col-sm-2 col-form-label"> كلمات </label>
                            <div class="col-sm-10">
                                <input name='tages' value=' {{$array?? ''}}' id="keywords" class="form-control basic_tag" >
                            </div>
                        </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>  الخريطة</label>
                                    <textarea id="map" class="form-control" rows="3" name="map">

                                  {{$row['map']??''}}
                               </textarea>
                                </div>
                            </div>

                        @foreach(all_lang() as $key=>$lang)
                        <div class="col-12">
                            <div class="form-group">
                                <label>  وصف  الموقع باللغة {{$lang['native']}}</label>
                               <textarea id="{{$key}}.short_description" class="form-control" rows="3" name="{{$key}}[short_description]">{{isset($row)?$row->getTranslationOrNew($key)->short_description:''}}
                               </textarea>
                            </div>
                        </div>
                        @endforeach

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> About title</label>
                                    <input  name="about_title" value="{{$settings['about_title']??''}}" id="about_title" class="form-control" placeholder="About Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>CEO Title</label>
                                    <input  name="about_title2" value="{{$settings['about_title2']??''}}" id="about_title2" class="form-control" placeholder="About Title 2">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> Block 1 Title</label>
                                    <input  name="block1_t" value="{{$settings['block1_t']??''}}" id="block1_t" class="form-control" placeholder="Block 1 Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Block 1 Content</label>
                                    <input  name="block1_c" value="{{$settings['block1_c']??''}}" id="block1_c" class="form-control" placeholder="Block 1 Content">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> Block 2 Title</label>
                                    <input  name="block2_t" value="{{$settings['block2_t']??''}}" id="block2_t" class="form-control" placeholder="Block 2 Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Block 2 Content</label>
                                    <input  name="block2_c" value="{{$settings['block2_c']??''}}" id="block2_c" class="form-control" placeholder="Block 2 Content">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> Block 3 Title</label>
                                    <input  name="block3_t" value="{{$settings['block3_t']??''}}" id="block3_t" class="form-control" placeholder="Block 3 Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Block 3 Content</label>
                                    <input  name="block3_c" value="{{$settings['block3_c']??''}}" id="block3_c" class="form-control" placeholder="Block 3 Content">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> What we have?</label>
                                    <input  name="wwh" value="{{$settings['wwh']??''}}" id="wwh" class="form-control" placeholder="Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Content</label>
                                    <input  name="wwhc" value="{{$settings['wwhc']??''}}" id="wwhc" class="form-control" placeholder="Content">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> What we can</label>
                                    <input  name="wwc" value="{{$settings['wwc']??''}}" id="wwc" class="form-control" placeholder="Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> Content</label>
                                    <input  name="wwcc" value="{{$settings['wwcc']??''}}"  id="wwcc" class="form-control" placeholder=" Content">
                                </div>
                            </div>

                            @foreach(all_lang() as $key=>$lang)
                        <div class="col-12">
                            <div class="form-group">
                                <label>  وصف الصفحة الرئيسية باللغة {{$lang['native']}}</label>
                               <textarea id="{{$key}}.about" class="form-control textarea "  name="{{$key}}[about]">{{isset($row)?$row->getTranslationOrNew($key)->about:''}}</textarea>
                            </div>
                        </div>
                            @endforeach
                            <div class="col-12">
                                <div class="form-group">
                                    <label>CEO نص </label>
                                    <textarea id="about_sub" class="form-control textarea "  name="about_sub">{!! $settings->about_sub !!}</textarea>
                                </div>
                            </div>
                            @foreach(all_lang() as $key=>$lang)
                        <div class="col-12">
                            <div class="form-group">
                                <label>  نص الطلب باللغة {{$lang['native']}}</label>
			<input required type="text" name="{{$key}}[request_title]" value="{{isset($row)?$row->getTranslationOrNew($key)->request_title:''}}" id="{{$key}}.request_title" class="form-control" placeholder="ادخل اسم الموقع بللغة {{$lang['native']}}">	
                               <!--<textarea id="{{$key}}.request_title" class="form-control textarea "  name="{{$key}}[request_title]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->request_title:''}}
                               </textarea>-->
                            </div>
                        </div>
                            @endforeach
                            @foreach(all_lang() as $key=>$lang)
                        <div class="col-12">
                            <div class="form-group">
                                <label>  نص التواصل باللغة {{$lang['native']}}</label>
                               <textarea id="{{$key}}.contact_text" class="form-control  "  name="{{$key}}[contact_text]">{{isset($row)?$row->getTranslationOrNew($key)->contact_text:''}}</textarea>
                            </div>
                        </div>
                            @endforeach




                        <div class="row">
                         <div class="col-md-3">
                             <div class="form-group">

                                 <label for="projectinput1">  {{ucfirst('لوجو')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['logo'])?getfile($row['logo']): getfile(0)}}">
                                 </div>
                                 <span id="logo" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload " type="file"


                                         class="form-control"

                                         name="logo">
                                 @error('logo')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>

                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة بديلة')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['default_image'])?getfile($row['default_image']): getfile(0)}}">
                                 </div>
                                 <span id="default_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload " type="file"


                                         class="form-control"

                                         name="default_image">
                                 @error('default_image')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('ايقون')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['icon'])?getfile($row['icon']): getfile(0)}}">
                                 </div>
                                 <span id="icon" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="icon">
                                 @error('icon')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة الصفحة الرئيسية')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['home_image'])?getfile($row['home_image']): getfile(0)}}">
                                 </div>
                                 <span id="home_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="home_image">
                                 @error('icon')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة الادمن')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['admin_image'])?getfile($row['admin_image']): getfile(0)}}">
                                 </div>
                                 <span id="admin_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="admin_image">
                                 @error('admin_image')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">
                                 <label for="projectinput1">  {{ucfirst('CEO Image')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['background_image'])?getfile($row['background_image']): getfile(0)}}">
                                 </div>
                                 <span id="background_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="background_image">
                                 @error('admin_image')
                                 <span class="text-danger">{{$message}}</span>
                                 @enderror
                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('CEO Signature')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['request_image'])?getfile($row['request_image']): getfile(0)}}">
                                 </div>
                                 <span id="request_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="request_image">

                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة المتجر')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px" src="{{isset($row['story_image'])?getfile($row['story_image']): getfile(0)}}">
                                 </div>
                                 <span id="story_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="story_image">

                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة Why Choose')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px"
                                          src="{{isset($row['factory_image'])?getfile($row['factory_image']): getfile(0)}}">
                                 </div>
                                 <span id="factory_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="factory_image">

                             </div>
                         </div>
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst('صورة Services')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px"
                                          src="{{isset($row['Portfolio_image'])?getfile($row['Portfolio_image']): getfile(0)}}">
                                 </div>
                                 <span id="Portfolio_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"


                                         class="form-control"

                                         name="Portfolio_image">

                             </div>
                         </div>
							
							<div class="col-md-3">
                             <div class="form-group ">
                                 <label for="projectinput1">  {{ucfirst('صورة اتصل بنا')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px"
                                          src="{{isset($row['contact_img'])?getfile($row['contact_img']): getfile(0)}}">
                                 </div>
                                 <span id="contact_img" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"  class="form-control" name="contact_img">
                             </div>
                         </div>
							
							<div class="col-md-3">
                             <div class="form-group ">
                                 <label for="projectinput1">  {{ucfirst('صورة Blog')}}  </label>
                                 <div class="pernt_image">
                                     <img class="show_image" width="100px" height="100px"
                                          src="{{isset($row['blog_img'])?getfile($row['blog_img']): getfile(0)}}">
                                 </div>
                                 <span id="contact_img" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                 <input  class="input_upload" type="file"  class="form-control" name="blog_img">
                             </div>
                         </div>
							
                            <div class="col-md-3">
                             <div class="form-group ">

                                 <label for="projectinput1">  {{ucfirst(' الملف')}}  </label>

                                 <input  class="form-control" type="file"


                                         class="form-control"

                                         name="pdf" id="pdf">

                             </div>
                         </div>

                        </div>






                    </div>

<div>
    <button type="submit" class="btn btn-primary">
        <i class="la la-check-square-o"></i> حفظ
    </button>
</div>

                </form>

            </div>
        </section>

    </div>
@endsection
@section('js')

    <script>
        $('[data-mask]').inputmask()

    </script>

    @endsection
