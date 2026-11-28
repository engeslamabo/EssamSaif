<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTestimonial;
use App\Http\Requests\UpdatTestimonial;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TestimonialController extends backendController
{
    public function __construct(Testimonial $model)
    {
        parent::__construct($model);
    }
     public function store(CreateTestimonial $request){

        $array=$request->except(["_token","image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"testimonial_image");
         }
          $this->model::create($array);
         return back();
     }
      public  function update(UpdatTestimonial $request,$id){
          $array=$request->except(["_token","image"]);
          if($request->hasFile('image')){
              $array['image']=$this->save_img($request['image'],"testimonial_image");
          }
          $row=$this->model::find($id);
          $row->update($array);
          return back();
      }
}
