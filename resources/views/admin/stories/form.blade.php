
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>اسم المشروع باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[title]" value="{{isset($row)?$row->getTranslationOrNew($key)->title:''}}" id="{{$key}}.title" class="form-control"
                       placeholder="ادخل اسم المنتج بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach

        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  وصف  المشروع باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.description" class="form-control  "  name="{{$key}}[description]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->description:''}}
                               </textarea>
                </div>
            </div>
        @endforeach

</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label>العام</label>
        <input class="form-control" name="year" id="year" value="{{$row['year']??''}}" >

    </div>


    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة المشروع </label>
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
