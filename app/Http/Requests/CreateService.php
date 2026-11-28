<?php

namespace App\Http\Requests;

use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateService extends FormRequest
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

        $rule=RuleFactory::make([
            "%name%"=>['required'],
        ]);
        $rules=[
            "image"=>['required']
        ];
        $array=array_merge($rule,$rules);

        return $array;
    }
}
