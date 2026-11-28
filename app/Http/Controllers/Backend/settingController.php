<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;
use App\Http\Requests\setings\setingcreate;
use App\Models\Setting;
use App\Models\SettingsTags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class settingController extends backendController
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        all_lang();
        $route_pref = $this->route_pref();

        $where = $this->where();

        $array='';
        $row = $this->model->first();
        if($row) {
            $keywords = $row->keywords()->get()->pluck('tag')->toArray();

            $array = implode(',', $keywords);
        }

        return view('admin.' . $route_pref . '.index', compact('row', 'array','route_pref'));

    }

    public  function store(setingcreate $request){
        $array=$request->except(['default_image','logo',"Portfolio_image","pdf","factory_image",'tages',"story_image","request_image",'icon','admin_image',"home_image","background_image"]);

        if($request->hasFile('default_image')){
            $array['default_image']=$this->save_img($request['default_image'],'setting','default_image');

        }
        if($request->hasFile('factory_image')){
            $array['factory_image']=$this->save_img($request['factory_image'],'setting','factory_image');

        }
        if($request->hasFile('Portfolio_image')){
            $array['Portfolio_image']=$this->save_img($request['Portfolio_image'],'setting','Portfolio_image');

        }
        if($request->hasFile('pdf')){
            $array['pdf']=$this->save_img($request['pdf'],'setting','pdf');

        }
        if($request->hasFile('logo')){
            $array['logo']=$this->save_img($request['logo'],'setting','logo');

        }
        if($request->hasFile('admin_image')){
            $array['admin_image']=$this->save_img($request['admin_image'],'setting','admin_image');

        }
        if($request->hasFile('home_image')){
            $array['home_image']=$this->save_img($request['home_image'],'setting','home_image');

        }
        if($request->hasFile('icon')){
            $array['icon']=$this->save_img($request['icon'],'setting','icon');

        }
        if($request->hasFile('background_image')){
            $array['background_image']=$this->save_img($request['background_image'],'setting','background_image');

        }
        if($request->hasFile('request_image')){
            $array['request_image']=$this->save_img($request['request_image'],'setting','request_image');

        }
        if($request->hasFile('story_image')){
            $array['story_image']=$this->save_img($request['story_image'],'setting','story_image');

        }
        if($request->hasFile('blog_img')){
            $array['blog_img']=$this->save_img($request['blog_img'],'setting','blog_img');

        }
		if($request->hasFile('contact_img')){
            $array['contact_img']=$this->save_img($request['contact_img'],'setting','contact_img');

        }

        $row=$this->model::create($array);
        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                SettingsTags::create(
                    [
                        'setting_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

        return back();
    }
    public function update(setingcreate $request,$id){

      $row=Setting::find($id);
        $array=$request->except(['default_image','logo',"Portfolio_image","pdf",'icon',"story_image","factory_image","request_image",'tages','admin_image',"background_image","home_image"]);
        if($request->hasFile('default_image')){
            $array['default_image']=$this->save_img($request['default_image'],'setting','default_image');

        }
        if($request->hasFile('factory_image')){
            $array['factory_image']=$this->save_img($request['factory_image'],'setting','factory_image');

        }
        if($request->hasFile('pdf')){
            $array['pdf']=$this->save_img($request['pdf'],'setting','pdf');

        }
        if($request->hasFile('Portfolio_image')){
            $array['Portfolio_image']=$this->save_img($request['Portfolio_image'],'setting','Portfolio_image');

        }

        if($request->hasFile('home_image')){
            $array['home_image']=$this->save_img($request['home_image'],'setting','home_image');

        }
        if($request->hasFile('logo')){
            $array['logo']=$this->save_img($request['logo'],'setting','logo');

        }
        if($request->hasFile('icon')){
            $array['icon']=$this->save_img($request['icon'],'setting','icon');

        }
        if($request->hasFile('admin_image')){
            $array['admin_image']=$this->save_img($request['admin_image'],'setting','admin_image');

        }
        if($request->hasFile('request_image')){
            $array['request_image']=$this->save_img($request['request_image'],'setting','request_image');

        }
        if($request->hasFile('background_image')){
            $array['background_image']=$this->save_img($request['background_image'],'setting','background_image');
        }
        if($request->hasFile('story_image')){
            $array['story_image']=$this->save_img($request['story_image'],'setting','story_image');
        }
        if($request->hasFile('blog_img')){
            $array['blog_img']=$this->save_img($request['blog_img'],'setting','blog_img');

        }
		if($request->hasFile('contact_img')){
            $array['contact_img']=$this->save_img($request['contact_img'],'setting','contact_img');

        }

        $row->update($array);
        SettingsTags::where(['setting_id' => $row['id']])->delete();
        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                SettingsTags::create(
                    [
                        'setting_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

        return back();

    }
}
