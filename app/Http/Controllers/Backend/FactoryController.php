<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\FactoryRequest;
use App\Models\AboutFactoryImage;
use App\Models\CreativeImage;
use App\Models\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class FactoryController extends backendController
{
    public function __construct(Factory $model)
    {
        parent::__construct($model);
    }


    public function index()
    {
        all_lang();
        $route_pref = $this->route_pref();

        $where = $this->where();


        $row = $this->model->first();
        $about_image=AboutFactoryImage::get();
        $images=CreativeImage::get();





        return view('admin.' . $route_pref . '.index', compact('row', "about_image","images",'route_pref'));

    }



    public function store(FactoryRequest $request)
    {
        // استبعاد الحقول الخاصة بالصور اللي هنتعامل معاها يدويًا
        $array = $request->except(["_token", "about_images", "photos", "image1", "image2", "image3"]);

        // رفع الصور وتخزين المسارات في المصفوفة
        if ($request->hasFile('image1')) {
            $array['image1'] = $this->save_img($request->file('image1'), "factory_images");
        }

        if ($request->hasFile('image2')) {
            $array['image2'] = $this->save_img($request->file('image2'), "factory_images");
        }

        if ($request->hasFile('image3')) {
            $array['image3'] = $this->save_img($request->file('image3'), "factory_images");
        }

        // إنشاء السجل الرئيسي
        $row = $this->model::create($array);

        // حفظ صور about_images المرتبطة بالمصنع
        if ($request->filled('about_images')) {
            foreach ($request['about_images'] as $image) {
                AboutFactoryImage::create([
                    "factory_id" => $row->id,
                    "image_id" => $image
                ]);
            }
        }

        // حفظ صور photos المرتبطة بالإبداع
        if ($request->filled('photos')) {
            foreach ($request['photos'] as $image) {
                CreativeImage::create([
                    "factory_id" => $row->id,
                    "image_id" => $image
                ]);
            }
        }

        return back()->with('success', 'تم الحفظ بنجاح');
    }

    public  function update(FactoryRequest $request,$id){

        $array=$request->except(["_token","about_images","photos","_method"]);



$row=$this->model::find($id);

        $row->update($array);

         foreach ($request['about_images'] as $image){
             AboutFactoryImage::updateorcreate([
                 "image_id"=>$image
             ]);
         }

          foreach ($request['photos'] as $image){
            CreativeImage::updateorcreate([
                "image_id"=>$image
            ]);

          }


        return back();
    }



}
