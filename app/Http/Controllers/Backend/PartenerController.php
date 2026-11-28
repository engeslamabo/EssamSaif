<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PertnerRequest;
use App\Models\Prtener;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PartenerController extends backendController
{
    public function __construct(Prtener $model)
    {
        parent::__construct($model);
    }
     public function store(PertnerRequest $request){
        $this->model::create([
            "image"=>$this->save_img($request['image'],"prtener_image")
        ]);
        return back();

     }
     public function update(PertnerRequest $request,$id){
        $this->model::where("id",$id)->update([
            "image"=>$this->save_img($request['image'],"prtener_image")
        ]);
        return back();

     }
}
