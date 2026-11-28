<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTeam;
use App\Http\Requests\UpdatTeam;
use App\Models\Team;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TeamController extends backendController
{
    public function __construct(Team $model)
    {
        parent::__construct($model);
    }
     public function store(CreateTeam $request){

        $array=$request->except(["_token","image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"team_image");
         }
          $this->model::create($array);
         return back();
     }
      public  function update(UpdatTeam $request,$id){
          $array=$request->except(["_token","image"]);
          if($request->hasFile('image')){
              $array['image']=$this->save_img($request['image'],"team_image");
          }
          $row=$this->model::find($id);
          $row->update($array);
          return back();
      }
}
