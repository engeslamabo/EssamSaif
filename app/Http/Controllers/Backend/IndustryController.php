<?php

namespace App\Http\Controllers\Backend;

use App\Models\Industry;
use Illuminate\Http\Request;

class IndustryController extends backendController
{
    public function __construct(Industry $model)
    {
        parent::__construct($model);
    }

    public function store(Request $request)
    {
        $data = $request->except('_token', 'image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->save_img($request->file('image'), 'industries');
        }

        $this->model->create($data);
        return redirect()->route($this->getClassNameFromModel() . '.index');
    }

    public function update(Request $request, $id)
    {
        $realId = is_numeric($id) ? $id : decrypt($id);
        $row = $this->model->findOrFail($realId);
        $data = $request->except('_token', '_method', 'image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->save_img($request->file('image'), 'industries');
        }

        $row->update($data);
        return redirect()->route($this->getClassNameFromModel() . '.index');
    }
}