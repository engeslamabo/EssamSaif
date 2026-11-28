<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateStory;
use App\Http\Requests\UpdateStory;
use App\Models\Story;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class StoryController extends backendController
{
    public function __construct(Story $model)
    {
        parent::__construct($model);
    }
    public function store(CreateStory $request){
        $array=$request->except(["_token","image"]);
        if ($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"story_image");
        }
        $this->model::create($array);
        return back();

    }
    public function update(UpdateStory $request,$id){
        $array=$request->except(["_token","image"]);
        if ($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"story_image");
        }
        $row=$this->model::find($id);
        $row->update($array);
        return back();

    }
}
