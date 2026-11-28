<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateHowitwork;
use App\Http\Requests\UpdatHowitwork;
use App\Models\Howitwork;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class HowitworkController extends backendController
{
    public function __construct(Howitwork $model)
    {
        parent::__construct($model);
    }
     public function store(CreateHowitwork $request){

        $array=$request->except(["_token","image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"howitwork_image");
         }
          $this->model::create($array);
         return back();
     }
      public  function update(UpdatHowitwork $request,$id){
          $array=$request->except(["_token","image"]);
          if($request->hasFile('image')){
              $array['image']=$this->save_img($request['image'],"howitwork_image");
          }
          $row=$this->model::find($id);
          $row->update($array);
          return back();
      }
}
