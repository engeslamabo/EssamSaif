
<div class="form-group row">
    @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>اسم الفرع باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[name]" value="{{isset($row)?$row->getTranslationOrNew($key)->name:''}}" id="{{$key}}.name" class="form-control"
                       placeholder="ادخل اسم الفرع بللغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach
        @foreach(all_lang() as $key=>$lang)
        <div class="col-md-6">
            <div class="form-group">
                <label>عنوان الفرع باللغة {{$lang['native']}}</label>
                <input required type="text" name="{{$key}}[address]"
                       value="{{isset($row)?$row->getTranslationOrNew($key)->address:''}}"
                       id="{{$key}}.address" class="form-control"
                       placeholder="ادخل عنوان الفرع بلغة {{$lang['native']}}">
            </div>
        </div>
    @endforeach


</div>




<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
