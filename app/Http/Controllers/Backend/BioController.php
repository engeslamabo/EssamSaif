<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateBio;
use App\Http\Requests\UpdateBio;
use App\Models\Bio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BioController extends backendController
{
    public function __construct(Bio $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        all_lang();
        $route_pref = $this->route_pref();

        $where = $this->where();

        $array='';
        $row = $this->model->first();





        return view('admin.' . $route_pref . '.index', compact('row', 'array','route_pref'));

    }

     public function store(CreateBio $request){
        $array=$request->except(["image", "image_vision", "image_mission",
            "image_goal","_token","bio_image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"bio_image");
         }
         if($request->hasFile('image_vision')){
             $array['image_vision']=$this->save_img($request['image_vision'],"bio_image");
         }
         if($request->hasFile('image_mission')){
             $array['image_mission']=$this->save_img($request['image_mission'],"bio_image");
         }
         if($request->hasFile('image_goal')){
             $array['image_goal']=$this->save_img($request['image_goal'],"bio_image");
         }
         if($request->hasFile('bio_image')){
             $array['bio_image']=$this->save_img($request['bio_image'],"bio_image");
         }
          $this->model::create($array);
         return back();

}
public function update(UpdateBio $request,$id){
        $array=$request->except(["image", "image_vision", "image_mission",
            "image_goal","_token","bio_image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"bio_image");
         }
         if($request->hasFile('image_vision')){
             $array['image_vision']=$this->save_img($request['image_vision'],"bio_image");
         }
         if($request->hasFile('image_mission')){
             $array['image_mission']=$this->save_img($request['image_mission'],"bio_image");
         }
         if($request->hasFile('image_goal')){
             $array['image_goal']=$this->save_img($request['image_goal'],"bio_image");
         }
         if($request->hasFile('bio_image')){
             $array['bio_image']=$this->save_img($request['bio_image'],"bio_image");
         }
         $row=$this->model::find($id);
          $row->update($array);
         return back();

}
}
