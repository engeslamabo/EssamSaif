<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Http\Requests\UpdateBlog;
use App\Models\Blog;
use App\Models\BlogTage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BlogController extends backendController
{
    public function __construct(Blog $model)
    {
        parent::__construct($model);
    }
    protected function append()
    {


        $array=[

            "array"=>""
        ];
        if(\request()->route()->hasParameter("blog")){
            $keywords = $this->model::find(decrypt(\request()->route()->parameter('blog')))->keywords()->get()->pluck('tag')->toArray();

            $array['array'] = implode(',', $keywords);

        }
        return $array;
    }
     public function store(BlogRequest $request){
        $array=$request->except(["_token","image"]);
         if($request->hasFile('image')){
             $array['image']=$this->save_img($request['image'],"blog_image");
         }
         $row=$this->model::create($array);
         if(json_decode($request['tages'])!=null){
             foreach (json_decode($request['tages']) as $keywords) {
                 BlogTage::create(
                     [
                         'blog_id' => $row['id'],
                         'tag' => $keywords->value
                     ]
                 );
             }
         }
         return back();


     }
      public function update(UpdateBlog $request,$id){
        $row=$this->model::find($id);
          $array=$request->except(["_token","image","_method"]);
          if($request->hasFile('image')){
              $array['image']=$this->save_img($request['image'],"blog_image");
          }
         $row->update($array);
          BlogTage::where(['blog_id' => $row['id']])->delete();
          if(json_decode($request['tages'])!=null){
              foreach (json_decode($request['tages']) as $keywords) {
                  BlogTage::create(
                      [
                          'blog_id' => $row['id'],
                          'tag' => $keywords->value
                      ]
                  );
              }
          }
          return back();

      }
}
