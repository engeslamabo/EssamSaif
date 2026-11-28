<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProductItem;
use App\Http\Requests\UpdateProductItem;
use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Http\Request;

class ProductItemController extends backendController
{
    public function __construct(ProductItem $model)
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

    public function store(CreateProductItem $request){
        $array=$request->except(["_token"]);
        $array['image']=$this->save_img($request['image'],"product_image");


        $row= $this->model::create($array);


        return back();
    }
    public function update(UpdateProductItem $request,$id){
        $row=$this->model::find($id);
        $array=$request->except(["image"]);

        if($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"product_image");
        }
        $row->update($array);


        return back();
    }
}
