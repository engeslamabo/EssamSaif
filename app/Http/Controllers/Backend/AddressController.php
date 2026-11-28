<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Models\Address;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AddressController extends backendController
{
    public function __construct(Address $model)
    {
        parent::__construct($model);
    }
     public function store(AddressRequest  $request){
        $array=$request->except("_token");
        $this->model::create($array);
        return back();

     }
     public function update(AddressRequest  $request,$id){
        $array=$request->except(["_token","_method"]);
        $row=$this->model::find($id);
        $row->update($array);
        return back();

     }
}
