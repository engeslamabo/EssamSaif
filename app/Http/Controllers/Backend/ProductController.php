<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateProduct;
use App\Http\Requests\updateProduct;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductOption;
use App\Models\ProductTag;
use App\Models\RequestProduct;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductController extends backendController
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }
     protected function append()
     {


         $array=[
             "categories"=>Service::where("parent_id",">",0)->get(),
             "array"=>""
         ];
         if(\request()->route()->hasParameter("product")){
             $keywords = $this->model::find(decrypt(\request()->route()->parameter('product')))->keywords()->get()->pluck('tag')->toArray();

             $array['array'] = implode(',', $keywords);

         }
         return $array;
     }

    public function store(CreateProduct $request){
        $array = $request->except(["photos","tages","pdf","banner"]);

    // image
    $array['image'] = $this->save_img($request['image'], "product_image");
	
	// banner
    $array['banner'] = $this->save_img($request['banner'], "product_banner");

    // PDF
    if($request->hasFile('pdf')){
        $array['pdf'] = $this->save_img($request['pdf'], "product_pdf");
    }

    $row = $this->model::create($array);
       if(isset($request['photos'])) {
           foreach ($request['photos'] as $image_id) {
               ProductImage::create([
                   "product_id" => $row['id'],
                   "image" => $image_id
               ]);

           }
       }



        if(json_decode($request['tages'])!=null){
            foreach (json_decode($request['tages']) as $keywords) {
                ProductTag::create(
                    [
                        'product_id' => $row['id'],
                        'tag' => $keywords->value
                    ]
                );
            }
        }

return back();
     }
      public function update(updateProduct $request, $id)
{
    $row = $this->model::findOrFail($id);

    $array = $request->except(["photos", "tages", "image", "pdf", "banner"]);

    // Image
    if ($request->hasFile('image')) {
        $array['image'] = $this->save_img($request->file('image'), "product_image");
    }

    // Banner
    if ($request->hasFile('banner')) {
        $array['banner'] = $this->save_img($request->file('banner'), "product_banner");
    }

    // PDF
    if ($request->hasFile('pdf')) {
        $array['pdf'] = $this->save_img($request->file('pdf'), "product_pdf");
    }

    $row->update($array);

    // Photos
    if ($request->has('photos')) {

        // لو عايز تمسح القديم وتضيف الجديد فقط
        ProductImage::where('product_id', $row->id)->delete();

        foreach ($request->photos as $image_id) {
            ProductImage::create([
                'product_id' => $row->id,
                'image'      => $image_id,
            ]);
        }
    }

    // Tags
    ProductTag::where('product_id', $row->id)->delete();

    if ($request->filled('tages') && json_decode($request->tages) != null) {
        foreach (json_decode($request->tages) as $keywords) {
            ProductTag::create([
                'product_id' => $row->id,
                'tag'        => $keywords->value,
            ]);
        }
    }

    return back();
}
       public function dalet_image(Request  $request){

        ProductImage::where('image',$request['id'])->delte();
        $this->remove_img($request['id']);
         return back();


       }
        public function get_request(){
        $rows=RequestProduct::where("product_id",">",0)->latest()->get();
        return view("admin.products.get_product",compact("rows"));

        }
	
	 	public function delete_request($id){
        $rows=RequestProduct::findOrFail($id)->delete();
        return back();

        }
        public function general_request(){
        $rows=RequestProduct::where("product_id",0)->latest()->get();
        $general_request=true;
        return view("admin.products.get_product",compact("rows",'general_request'));

        }

}
