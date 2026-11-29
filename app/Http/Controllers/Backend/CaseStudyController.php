<?php

namespace App\Http\Controllers\Backend;

use App\Models\CaseStudy;
use Illuminate\Http\Request;

class CaseStudyController extends backendController
{
    public function __construct(CaseStudy $model)
    {
        parent::__construct($model);
    }

    public function store(Request $request)
    {
        $array = $request->except(['_token', 'image']);
        $array['is_illustrative'] = $request->has('is_illustrative') ? 1 : 0;

        if ($request->hasFile('image')) {
            $array['image'] = $this->save_img($request['image'], 'case_studies_image');
        }

        $this->model::create($array);
        return back();
    }

    public function update(Request $request, $id)
    {
        $row = $this->model::findOrFail($id);
        $array = $request->except(['_token', 'image', '_method']);
        $array['is_illustrative'] = $request->has('is_illustrative') ? 1 : 0;

        if ($request->hasFile('image')) {
            $array['image'] = $this->save_img($request['image'], 'case_studies_image');
        }

        $row->update($array);
        return back();
    }
}