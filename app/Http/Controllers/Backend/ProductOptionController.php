<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductOption;
use App\Http\Requests\UpdateProductOption;
use App\Models\Product;
use App\Models\ProductOption;
use Illuminate\Http\Request;

class ProductOptionController extends backendController
{
    public function __construct(ProductOption $model)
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

    public function store(CreateProductOption $request){
        $array=$request->except(["_token"]);
        $array['image']=$this->save_img($request['image'],"product_image");


        $row= $this->model::create($array);


        return back();
    }
    public function update(UpdateProductOption $request,$id){
        $row=$this->model::find($id);
        $array=$request->except(["image"]);

        if($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"product_image");
        }
        $row->update($array);


        return back();
    }
}
