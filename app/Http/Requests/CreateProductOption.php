<?php

namespace App\Http\Requests;

use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateProductOption extends FormRequest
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
            "%value%"=>['required'],
            "%title%"=>"required"
        ]);
        $rule= [
            "product_id"=>"required",
            "image"=>['required']
        ];
        $array=array_merge($rules,$rule);
        return  $array;
    }
}
