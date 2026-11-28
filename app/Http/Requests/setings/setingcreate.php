<?php

namespace App\Http\Requests\setings;

use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class setingcreate extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rule = RuleFactory::make([
            '%name%'              => ['required'],
            '%about%'             => ['required'],
            '%short_description%' => ['required'],
        ]);

        if ($this->isMethod('post')) {

            $rules = [
                'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,svg'],
                'icon' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,svg'],
                'default_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            ];

        } else {

            $rules = [
                'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg'],
                'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg'],
                'default_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            ];
        }

        return array_merge($rule, $rules);
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            '*.name.required' => 'Site Name is needed',
            '*.about.required' => 'About is Needed',
            '*.short_description.required' => 'Description is Needed',

            'logo.required' => 'Logo is Needed',
            'logo.image' => 'Logo not images',

            'icon.required' => 'Icon is Needed',
            'icon.image' => 'Icon not image',

            'default_image.required' => 'Default image is Needed',
            'default_image.image' => 'Default image is not image',
        ];
    }
}