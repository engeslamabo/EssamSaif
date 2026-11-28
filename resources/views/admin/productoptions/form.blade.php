
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>العنوان  باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[title]" value="{{isset($row)?$row->getTranslationOrNew($key)->title:''}}" id="{{$key}}.title" class="form-control"
                       placeholder="ادخل العنوان بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach
        @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>القيمة  باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[value]" value="{{isset($row)?$row->getTranslationOrNew($key)->value:''}}" id="{{$key}}.value" class="form-control"
                       placeholder="ادخل القيمة بلغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach



</div>

<div class="row">

    <div class="col-md-6 form-group">
        <label class="col-form-label">المنتج </label>
        <select name="product_id" id="product_id" class="form-control  select">
            <option value="0"> اختار المنتج </option>
            @foreach($append['products'] as $product)
                <option {{isset($row)&&$row['product_id']==$product['id']?"selected":""}}  value="{{$product['id']}}">{{$product['title']}}</option>


            @endforeach

        </select>


    </div>
    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة   </label>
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
        <button onclick="save_form($(this),event)"   type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
