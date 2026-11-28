
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>العنوان باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[title]" value="{{isset($row)?$row->getTranslationOrNew($key)->title:''}}" id="{{$key}}.title" class="form-control"
                       placeholder="ادخل العنوان بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach
        @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>العنوان من نحن باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[title_about]" value="{{isset($row)?$row->getTranslationOrNew($key)->title_about:''}}" id="{{$key}}.title_about" class="form-control"
                       placeholder="ادخل عنوان من نحن بلغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach

        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  وصف   الصفحة  باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.description" class="form-control textarea "  name="{{$key}}[description]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->description:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  نحن   باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.about" class="form-control textarea "  name="{{$key}}[about]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->about:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  رؤيتنا   باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.vision" class="form-control textarea "  name="{{$key}}[vision]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->vision:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  مهمتنا   باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.mission" class="form-control textarea "  name="{{$key}}[mission]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->mission:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  اهدافنا   باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.goal" class="form-control textarea "  name="{{$key}}[goal]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->goal:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
    <div class="col-md-6 form-group">
        <label>الفديو</label>
        <input class="form-control" value="{{$row['youtube']??''}}" name="youtube" id="youtube">

    </div>

</div>

<div class="row">
    <div class="col-md-3">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صورة ')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['image'])?getfile($row['image']): getfile(0)}}">
            </div>
            <span id="image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload" type="file"


                    class="form-control"

                    name="image">

        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صور رؤيتنا ')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['image_vision'])?getfile($row['image_vision']): getfile(0)}}">
            </div>
            <span id="image_vision" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload" type="file"


                    class="form-control"

                    name="image_vision">

        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صور مهمتنا ')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['image_mission'])?getfile($row['image_mission']): getfile(0)}}">
            </div>
            <span id="image_mission" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload" type="file"


                    class="form-control"

                    name="image_mission">

        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صور اهدافنا ')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['image_goal'])?getfile($row['image_goal']): getfile(0)}}">
            </div>
            <span id="image_goal" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload" type="file"


                    class="form-control"

                    name="image_goal">

        </div>
    </div>

 <div class="col-md-3">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صور الخارجية ')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px"
                     src="{{isset($row['bio_image'])?getfile($row['bio_image']): getfile(0)}}">
            </div>
            <span id="bio_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload" type="file"


                    class="form-control"

                    name="bio_image">

        </div>
    </div>



</div>






<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
