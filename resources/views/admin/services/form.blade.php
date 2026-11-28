
<div class="form-group row">

    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>اسم اقسم باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[name]" value="{{isset($row)?$row->getTranslationOrNew($key)->name:''}}" id="{{$key}}.name" class="form-control"
                       placeholder="ادخل اسم القسم بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach



        @foreach(all_lang() as $key=>$lang)
    <div class="col-12">
        <div class="form-group">
            <label> وصف القسم باللغة {{$lang['native']}}</label>
            <textarea id="{{$key}}.description" class="form-control" rows="3" name="{{$key}}[description]">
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
        <label class="col-form-label">القسم الرئيسي</label>
        <select name="parent_id" id="parent_id" class="form-control  select">
            <option value="0"> اختار القسم الرئيسي</option>
            @foreach($append['parents'] as $serve)
                <option {{isset($row)&&$row['parent_id']==$serve['id']?"selected":""}}  value="{{$serve['id']}}">{{$serve['name']}}</option>


            @endforeach

        </select>


    </div>
    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة القسم </label>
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
