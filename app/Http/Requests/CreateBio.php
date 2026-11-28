<?php

namespace App\Http\Requests;

use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateBio extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
       $rules=RuleFactory::make([
           "%title%"=>['required'],
       "%description%"=>['required'],
        "%title_about%"=>['required'],
       "%about%"=>['required'],
        "%vision%"=>['required'],
        "%mission%"=>['required'],
        "%goal%"=>['required']
       ]);
       $rule=[
           "youtube"=>['required'],
            "image"=>['required'],
            "image_vision"=>['required'],
            "image_mission"=>['required'],
            "image_goal"=>['required']

       ];
       $array=array_merge($rules,$rule);
       return  $array;
    }
}
