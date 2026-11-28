<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BlogComentComent extends backendController
{
    public function __construct(BlogComment $model)
    {
        parent::__construct($model);
    }
	
	public function destroy($id)
	{
		$comment = BlogComment::findOrFail($id)->delete();
		return back();
	}
}
