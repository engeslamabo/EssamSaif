<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateService;
use App\Http\Requests\UpdateService;
use App\Models\Service;
use App\Models\ServiseTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ServoceController extends backendController
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }
     protected function append()
     {
         $array=[
             "parents"=>$this->model::where("parent_id",0)->get(),
             "array"=>""
         ];
          if(\request()->route()->hasParameter("service")){
              $keywords = $this->model::find(decrypt(\request()->route()->parameter('service')))->keywords()->get()->pluck('tag')->toArray();

              $array['array'] = implode(',', $keywords);

          }
           return $array;

     }
      public function store(CreateService $request){

         $array=$request->except(["token",'tages']);
         $array['image']=$this->save_img($request['image'],"service_image");
          $row=$this->model::create($array);
          if(json_decode($request['tages'])!=null){
              foreach (json_decode($request['tages']) as $keywords) {
                  ServiseTag::create(
                      [
                          'service_id' => $row['id'],
                          'tag' => $keywords->value
                      ]
                  );
              }
          }
         return back();

      }
       public function update(UpdateService $request,$id){
        $row=$this->model::find($id);
           $array=$request->except(["token",'tages']);
        $array['image']=$row['image'];

        if($request->hasFile("image")){
            $array['image']=$this->save_img($request['image'],"service_image");
        }
        $row->update($array);

           ServiseTag::where(['service_id' => $row['id']])->delete();
           if(json_decode($request['tages'])!=null){
               foreach (json_decode($request['tages']) as $keywords) {
                   ServiseTag::create(
                       [
                           'service_id' => $row['id'],
                           'tag' => $keywords->value
                       ]
                   );
               }
           }

return back();
       }
}
