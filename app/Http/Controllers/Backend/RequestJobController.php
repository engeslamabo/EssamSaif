<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\RequetJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RequestJobController extends backendController
{
    public function __construct(RequetJob $model)
    {
        parent::__construct($model);
    }
	
	public function destroy($id)
	{
		$request = RequetJob::findOrFail($id)->delete();
		return back();
	}
}
