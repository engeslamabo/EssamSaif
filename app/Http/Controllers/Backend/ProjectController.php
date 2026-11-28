<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProject;
use App\Http\Requests\UpdateProject;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\ProjectTage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProjectController extends backendController
{
    public function __construct(Project $model)
    {
        parent::__construct($model);
    }

    protected function append()
    {


        $array=[

            "array"=>""
        ];
        if(\request()->route()->hasParameter("project")){
            $keywords = $this->model::find(decrypt(\request()->route()->parameter('project')))->keywords()->get()->pluck('tag')->toArray();

            $array['array'] = implode(',', $keywords);

        }
        return $array;
    }

    public function store(CreateProject $request){
        $array=$request->except(["photos","tages"]);
        $array['image']=$this->save_img($request['image'],"project_image");


        $row= $this->model::create($array);
        if(isset($request['photos'])) {
            foreach ($request['photos'] as $image_id) {
                ProjectImage::create([
                    "project_id" => $row['id'],
                    "image" => $image_id
                ]);

            }
        }



        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                ProjectTage::create(
                    [
                        'project_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

        return back();
    }
    public function update(UpdateProject $request,$id){
        $row=$this->model::find($id);
        $array=$request->except(["photos","tages","image"]);

        if($request->hasFile('image')){
            $array['image']=$this->save_img($request['image'],"product_image");
        }
        $row->update($array);


        if(isset($request['photos'])) {
            foreach ($request['photos'] as $image_id) {
                ProjectImage::updateorcreate([
                    "project_id" => $row['id'],
                    "image" => $image_id
                ]);

            }
        }
        ProjectTage::where(['project_id' => $row['id']])->delete();
        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                ProjectTage::create(
                    [
                        'project_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }
        return back();
    }
    public function dalet_image(Request  $request){

        ProductImage::where('image',$request['id'])->delte();
        $this->remove_img($request['id']);
        return back();


    }

}
