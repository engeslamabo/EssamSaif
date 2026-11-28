
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>الاسم باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[name]"
                       value="{{isset($row)?$row->getTranslationOrNew($key)->name:''}}" id="{{$key}}.name" class="form-control"
                       placeholder="ادخل الاسم بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach
        @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>الوظيفة باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[position]"
                       value="{{isset($row)?$row->getTranslationOrNew($key)->position:''}}" id="{{$key}}.position" class="form-control"
                       placeholder="ادخل الوظيفة بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach
     @foreach(all_lang() as $key=>$lang)
        <div class="col-md-12">
            <div class="form-group">
                <label>الشهادة باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[testimonial]"
                       value="{{isset($row)?$row->getTranslationOrNew($key)->testimonial:''}}" id="{{$key}}.testimonial" class="form-control"
                       placeholder="ادخل الشهادة بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach


</div>

<div class="row">

    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة  </label>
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






<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
