
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>العنوان  باللغة {{$lang['native']}}</label>
              <textarea id="{{$key}}.text" class="form-control textarea "  name="{{$key}}[text]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->text:''}}
                               </textarea>
            </div>
        </div>
    @endforeach

    <div class="col-md-6 form-group">
        <label class="col-form-label">الرابط</label>
        <input name="url" value="{{$row['url']??''}}" id="url" class="form-control">

    </div>

    <div class=" col-md-6">
        <div class="form-grom">
            <label class="col-form-label">الحالة </label>
            <br>
            <input type="hidden" name="active" value="0">
            <div class="switch">
                <input name="active" {{isset($row['active'])&&$row['active']==1?'checked':''}}

                value="1" id="active" type="checkbox" class="switch-input" />
                <label for="active" class="switch-label"></label>
            </div>


        </div>
    </div>



</div>

<div class="row">


    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة البنر </label>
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
