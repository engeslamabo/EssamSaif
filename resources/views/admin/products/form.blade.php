
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>اسم المنتج باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[title]" value="{{isset($row)?$row->getTranslationOrNew($key)->title:''}}" id="{{$key}}.title" class="form-control"
                       placeholder="ادخل اسم المنتج بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach

        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  وصف   الصفحة المنتج باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.description" class="form-control textarea "  name="{{$key}}[description]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->description:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
    <div class="col-12">
        <label for="inputName" class=" col-form-label"> كلمات </label>
        <div class="col-sm-12">
            <input name='tages' value=' {{$array?? ''}}' id="keywords" class="form-control basic_tag" >
        </div>
    </div>
</div>

<div class="row">

    <div class="col-md-6 form-group">
        <label class="col-form-label">القسم </label>
        <select name="category_id" id="category_id" class="form-control  select">
            <option value="0"> اختار القسم </option>
            @foreach($append['categories'] as $serve)
                <option {{isset($row)&&$row['category_id']==$serve['id']?"selected":""}}  value="{{$serve['id']}}">{{$serve['name']}}</option>


            @endforeach

        </select>


    </div>
    <div class=" col-md-2 form-group ">
        <label for="projectinput1"> صورة المنتج </label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{isset($row['image'])?getfile($row['image']): getfile(0)}}">
        </div>
        <span id="image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input  class="input_upload " type="file"


                class="form-control"

                name="image">
        @error('image')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>
    <div class=" col-md-2 form-group ">
        <label for="projectinput1"> Banner </label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{isset($row['banner'])?getfile($row['banner']): getfile(0)}}">
        </div>
        <span id="banner" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input  class="input_upload " type="file" class="form-control" name="banner">
        @error('image')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>
	<div class="col-md-2 form-group">
    <label class="col-form-label"> PDF</label>
    <div class="pernt_image">
        @if(isset($row['pdf']))
            <a href="{{ getfile($row['pdf']) }}" target="_blank">Show File</a>
        @endif
    </div>
    <span onclick="upload_image($(this))"
          style="width: 120px;padding: 7px;margin: 10px 0"
          class="btn btn-success btn-lg">
        <i class="fas fa-upload"></i>  PDF
    </span>

    <input class="input_upload" type="file" name="pdf" accept="application/pdf">
</div>

<div class="col-md-6 form-group">
    <label class="col-form-label"> (URL)</label>
    <input type="url" name="url"
           value="{{ isset($row['url']) ? $row['url'] : '' }}"
           class="form-control"
           placeholder="https://example.com">
</div>
    <div class="col-12">
        <div class="pernt_image row" id="images_vue">
            @if(isset($row['images']))
                @foreach($row['images'] as $image)
                    <div class="col-3 single_image_upload"  >
                        <input type="hidden" name="photos[]" value="{{$image['image']}}"  >
                        <span class="btn" onclick="remove_image($(this),'{{$image['image']}}')">
                                             X
                                            </span>

                            <img title="{{getfile_name($image['image'])}}" width="100px" height="100px" src="{{getfile($image['image']??0)}}"  style="margin: 5px">


                    </div>
                @endforeach
            @endif

        </div>

        <span id="images"  style="padding: 7px ;margin: 10px 0"
              class="btn btn-primary btn-lg"><i class="fas fa-upload"></i> أضافة صور</span>
        <hr>
        <div class="progress mt-3" style="height: 0px ">
            <div class="progress-bar progress-bar-striped progress-bar-animated"
                 role="progressbar"  aria-valuemin="0" aria-valuemax="100" style="width: 0%; height: 100%">0</div>
        </div>

    </div>
</div>
{{--<div class="row department">--}}
{{--    <div class="form_debart col-12 mb-3">--}}
{{--        <div class="row">--}}
{{--            <div class="col-10">--}}
{{--            <div class="row">--}}
{{--                <div class="col-md-6">--}}
{{--                    <label class="col-form-label"> الاضافة </label>--}}
{{--                    <input class="form-control" name="option[]" >--}}

{{--                </div>--}}
{{--                <div class="col-md-3">--}}
{{--                    <label class="col-form-label"> القيمة </label>--}}
{{--                    <input class="form-control" name="value[]">--}}
{{--                </div>--}}

{{--                <div class=" col-md-3 form-group ">--}}

{{--                    <label for="projectinput1"> صورة  </label>--}}
{{--                    <div class="pernt_image">--}}
{{--                        <img class="show_image" width="100px" height="100px" src="{{isset($row['image'])?getfile($row['image']): getfile(0)}}">--}}
{{--                    </div>--}}
{{--                    <span id="image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>--}}
{{--                    <input   class="input_upload  input_upload1" type="file"--}}



{{--                            class="form-control"--}}
{{--onchange="input_file_change($(this))"--}}
{{--                            name="option_image[]">--}}
{{--                    @error('image')--}}
{{--                    <span class="text-danger">{{$message}}</span>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--            </div></div>--}}
{{--            <div class="col-2 remove_ro">--}}
{{--                <br>--}}
{{--                <br>--}}
{{--                <span onclick="add_debart($(this),event)" class="btn btn-success">--}}
{{--                         <i  class="fa fa-plus "></i>--}}
{{--                </span>--}}

{{--            </div>--}}
{{--        </div>--}}

{{--    </div>--}}

{{--</div>--}}





<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
