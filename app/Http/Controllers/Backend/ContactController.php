<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ContactController extends backendController
{
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }
	
	public function destroy($id)
	{
		$contact = Contact::findOrFail($id)->delete();
		return back();
	}
}
