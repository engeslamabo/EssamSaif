
<div class="form-group row">
    <div class="col-12 form-group">
        <label class="col-form-label">رابط اليوتيوب</label>
        <input class="form-control" name="youtube" id="youtube" value="{{$row['youtube']??''}}">

    </div>


        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  Static Equipment   باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.about_factory" class="form-control textarea "
                              name="{{$key}}[about_factory]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->about_factory:''}}
                               </textarea>
                </div>
            </div>
        @endforeach
        @foreach(all_lang() as $key=>$lang)
            <div class="col-12">
                <div class="form-group">
                    <label>  Static Equipment    باللغة {{$lang['native']}}</label>
                    <textarea id="{{$key}}.creativity" class="form-control textarea "  name="{{$key}}[creativity]">

                                   {{isset($row)?$row->getTranslationOrNew($key)->creativity:''}}
                               </textarea>
                </div>
            </div>
        @endforeach





</div>

<div class="row">

    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة1  </label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{isset($row['image1'])?getfile($row['image1']): getfile(0)}}">
        </div>
        <span id="image1" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input  class="input_upload " type="file" class="form-control" name="image1">
        @error('image1')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>

</div>
<div class="row">

    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة1  </label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{isset($row['image2'])?getfile($row['image2']): getfile(0)}}">
        </div>
        <span id="image2" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input  class="input_upload " type="file" class="form-control" name="image2">
        @error('image2')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>

</div>
<div class="row">

    <div class=" col-md-6 form-group ">

        <label for="projectinput1"> صورة1  </label>
        <div class="pernt_image">
            <img class="show_image" width="100px" height="100px" src="{{isset($row['image3'])?getfile($row['image3']): getfile(0)}}">
        </div>
        <span id="image3" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
        <input  class="input_upload " type="file" class="form-control" name="image3">
        @error('image3')
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>

</div>
<div class="col-12">
    <div class="pernt_image row" id="images_vue">

            @foreach($images as $image)
                <div class="col-3 single_image_upload"  >
                    <input type="hidden" name="photos[]" value="{{$image['image_id']}}"  >
                    <span class="btn" onclick="remove_image($(this),'{{$image['image_id']}}')">
                                             -
                                            </span>

                    <img title="{{getfile_name($image['image_id'])}}" width="100px" height="100px" src="{{getfile($image['image_id']??0)}}"  style="margin: 5px">


                </div>
            @endforeach


    </div>
    <span id="images"  style="padding: 7px ;margin: 10px 0"
          class="btn btn-primary btn-lg"><i class="fas fa-upload"></i> أضافة صور </span>
    <hr>
    <div class="progress mt-3" style="height: 0px ">
        <div class="progress-bar progress-bar-striped progress-bar-animated"
             role="progressbar"  aria-valuemin="0" aria-valuemax="100" style="width: 0%; height: 100%">0</div>
    </div>

</div>
<div class="col-12">
    <div class="pernt_image row" id="images_vue_new">

            @foreach($about_image as $image)
                <div class="col-3 single_image_upload"  >
                    <input type="hidden" name="about_images[]" value="{{$image['image_id']}}"  >
                    <span class="btn" onclick="remove_image($(this),'{{$image['image_id']}}')">
                                             -
                                            </span>

                    <img title="{{getfile_name($image['image_id'])}}" width="100px" height="100px" src="{{getfile($image['image_id']??0)}}"  style="margin: 5px">


                </div>
            @endforeach


    </div>

    <span id="images_new"  style="padding: 7px ;margin: 10px 0"
          class="btn btn-primary btn-lg"><i class="fas fa-upload"></i> أضافة صور Static Equipment </span>
    <hr>
    <div class="progress_new mt-3" style="height: 0px;overflow:hidden ">
        <div class="progress-bar progress-bar-striped progress-bar-animated"
             role="progressbar"  aria-valuemin="0" aria-valuemax="100" style="width: 0%; height: 100%">0</div>
    </div>

</div>







<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
