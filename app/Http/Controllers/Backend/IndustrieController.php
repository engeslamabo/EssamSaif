<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateIndustrie;
use App\Http\Requests\UpdateIndustrie;
use App\Models\Product;
use App\Models\Industrie;
use Illuminate\Http\Request;

class IndustrieController extends backendController
{
    public function __construct(Industrie $model)
    {
        parent::__construct($model);
    }
    protected function append()
    {
        $array=[
            "products"=>Product::get(),
        ];
        return $array;
    }

    public function store(CreateIndustrie $request){
        dd($request->all());
        $array=$request->except(["_token"]);
        $array['image']=$this->save_img($request['image'],"product_image");
        $row= $this->model::create($array);
        return back();
    }
    public function update(UpdateIndustrie $request,$id){
        $row=$this->model::find($id);
        $array=$request->except(["image"]);

        if($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"product_image");
        }
        $row->update($array);
        return back();
    }
}
