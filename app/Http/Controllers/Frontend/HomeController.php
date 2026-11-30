<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\ContectRequest;
use App\Http\Requests\JobRequest;
use App\Http\Requests\NewRequest;
use App\Models\AboutFactoryImage;
use App\Models\Address;
use App\Models\Bio;
use Str;
use App\Mail\notif;
use Illuminate\Support\Facades\Mail;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\BlogTage;
use App\Models\Contact;
use App\Models\CreativeImage;
use App\Models\Factory;
use App\Models\Job;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\Project;
use App\Models\Prtener;
use App\Models\RequestProduct;
use App\Models\RequetJob;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Story;
use App\Models\Subscribe;
use App\Models\Team;
use App\Models\Howitwork;
use App\Models\Testimonial;
use App\Models\Upload;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index(){
        $sliders=Slider::where("active",1)->latest()->get();
        $categories=Service::where("parent_id",0)->take(3)->get();
        $blogs=blog::take(6)->get();
        $testimonials=Testimonial::take(6)->get();
        $howitworks=Howitwork::take(4)->get();
        $products=Product::wherein("category_id",[2])->take(6)->get();
        $why=Product::wherein("category_id",[44])->take(6)->get();
        $prteners=Prtener::get();
        $title="Home";

         return view("frontend.home",compact('sliders','categories','title','blogs','testimonials','howitworks','products','why','prteners'));
    }
     public function ourproduct(){
         $categories=Service::where("parent_id",0)->get();
		 $title="Our Products";
         return view("frontend.ourproduct",compact('categories', 'title'));
     }
      public function products($id,$slug=null){
        $row=Service::findorfail($id);
        $title=$row['name'];
        $description=$row['description'];
        $keywords = $row->keywords()->get()->pluck('tag')->toArray();
        $tages= implode(',', $keywords);
		$prteners=Prtener::get();
        $categories=Service::where(["parent_id"=>$id])->get();
        $categories_id=Service::where(["parent_id"=>$id])->get()->pluck('id')->toarray();
        $products=Product::wherein("category_id",$categories_id)->get();
          return view("frontend.all_product",compact('categories','title','description',"products",'row','tages','prteners'));
      }
    public function solutions($id){
        $row=Service::findorfail($id);
        $title=$row['name'];
        $description=$row['description'];
        $keywords = $row->keywords()->get()->pluck('tag')->toArray();
        $tages= implode(',', $keywords);
        $categories=Service::where(["parent_id"=>$id])->get();
        $categories_id=Service::where(["parent_id"=>$id])->get()->pluck('id')->toarray();
        $products=Product::where(["category_id"=>$id])->get();
        return view("frontend.all_product",compact('categories','title','description',"products",'row','tages'));
    }
    public function services($id){
        $row=Service::findorfail($id);
        $title=$row['name'];
        $description=$row['description'];
        $keywords = $row->keywords()->get()->pluck('tag')->toArray();
        $tages= implode(',', $keywords);
        $categories=Service::where(["parent_id"=>$id])->get();
        $categories_id=Service::where(["parent_id"=>$id])->get()->pluck('id')->toarray();
        $products=Product::where(["category_id"=>$id])->get();
        return view("frontend.all_product",compact('categories','title','description',"products",'row','tages'));
    }
       public function show_products($id,$slug=null){
        $row=Product::findorfail($id);
           $title=$row['title'];
           $description=strip_tags($row['description']);
           $keywords = $row->keywords()->get()->pluck('tag')->toArray();
           $tages = implode(',', $keywords);
		   $prteners=Prtener::get();
           $products=Product::where("category_id",$row['category_id'])->take(6)->get();
           return view("frontend.product",compact('title','description',"products",'row','tages','prteners'));
       }
        public function all_projects(){
            $projects=Project::get();
			$title="All Projects";
            return view("frontend.all_project",compact('projects', 'title'));
        }
         public function show_project($id,$slug=null){
        $row=Project::find($id);
             $title=$row['title'];
             $description=strip_tags($row['description']);
             $keywords = $row->keywords()->get()->pluck('tag')->toArray();
             $tages = implode(',', $keywords);
             return view("frontend.show_project",compact('title','description','row','tages'));
         }
         public function all_blog(){
            $blogs=Blog::get();
			$title="Blogs";
            return view("frontend.all_blog",compact('blogs', 'title'));
        }
    
        public function industries()
        {
            $industries = \App\Models\Industry::orderBy('sort_order', 'asc')->latest()->get();
            $title = app()->getLocale() == 'ar' ? 'القطاعات' : 'Industries';
            return view('frontend.industries', compact('industries', 'title'));
        }

        public function industry_details($id)
        {
            $realId = is_numeric($id) ? $id : decrypt($id);
            $industry = \App\Models\Industry::findOrFail($realId);
            $relatedIndustries = \App\Models\Industry::where('id', '!=', $industry->id)->take(5)->get();
            $title = $industry->title;
            return view('frontend.industry_details', compact('industry', 'relatedIndustries', 'title'));
        }
        public function all_jobs()
        {
            $rows = Job::latest()->get();
            $title = app()->getLocale() == 'ar' ? 'الوظائف والفرص المهنية' : 'Careers';
            return view('frontend.all_jobs', compact('rows', 'title'));
        }

        public function show_jobs($id, $slug = null)
        {
            $row = Job::findOrFail($id);
            $title = $row->title;
            return view('frontend.show_job', compact('row', 'title'));
        }
        public function search_blog($tag){
        	$row_id=BlogTage::where("tag",$tag)->get()->pluck("blog_id")->toarray();
            $blogs=Blog::wherein("id",$row_id)->get();
            return view("frontend.all_blog",compact('blogs'));
        }
        
    public function save_img($filles,$path,$name=null){
        $type = array(
            "jpg"=>"image",
            "jpeg"=>"image",
            "png"=>"image",
            'jfif'=>"image",
            "svg"=>"image",
            "webp"=>"image",
            "gif"=>"image",
            "mp4"=>"video",
            "mpg"=>"video",
            "mpeg"=>"video",
            "webm"=>"video",
            "ogg"=>"video",
            "avi"=>"video",
            "mov"=>"video",
            "flv"=>"video",
            "swf"=>"video",
            "mkv"=>"video",
            "wmv"=>"video",
            "wma"=>"audio",
            "aac"=>"audio",
            "wav"=>"audio",
            "mp3"=>"audio",
            "zip"=>"archive",
            "rar"=>"archive",
            "7z"=>"archive",
            "doc"=>"document",
            "txt"=>"document",
            "docx"=>"document",
            "pdf"=>"document",
            "csv"=>"document",
            "xml"=>"document",
            "ods"=>"document",
            "xlr"=>"document",
            "xls"=>"document",
            "xlsx"=>"document"
        );

        $upload = new Upload;
        $ext=$filles->getClientOriginalExtension();
        if(isset($type[$filles->getClientOriginalExtension()]) &&$type[$filles->getClientOriginalExtension()]=='image'){
            $ext='webp';
        }
        if($name=='icon'){
            $ext='icon';
        }

        else{
            $upload->type = "others";
        }
        if($name== null){
            $name=time() . Str::random(10);

        }


        $file_name= $name . '.' . $ext;
        $upload['file_name'] = $path.'/'.$file_name;
        $upload['extension'] = $ext;

        $upload->file_size = $filles->getSize();

        $upload->file_original_name=$ext;
        $upload['user_id']=auth()->user()['id']??0;


        if($upload->save()){
            if (file_exists(public_path() . '/' . $file_name)) {
                unlink(public_path() . '/' . $file_name);
            }

            $filles->move(public_path($path), $file_name);
            return $upload['id'];
        }
    }
         public function save_job(JobRequest  $request){
        if($request->hasFile("cv")){
$image=$this->save_img($request['cv'],"job_file");

        }
RequetJob::create([
    "name"=>$request['name'],
    "job_id"=>$request['job_id']
    ,"file_id"=>$image
]);
			  $job=Job::find($request['job_id']);

             try {
                 $message=" تقديم علي الوظيفة  من".$request['name']." راجع الموقع ";
                 $title="تقديم على وظيفة ".$job['name']??'';
                 Mail::to("hr@uf.com.eg")->send(new notif($message,$title));

             }catch(\Exception $e){
dd($e);
             }

        return back();

         }



         public function show_blog($id,$slug=null){
        $row=Blog::find($id);
             $title=$row['title'];
             $description=strip_tags($row['description']);
             $keywords = $row->keywords()->get()->pluck('tag')->toArray();
             $relateds=Blog::where('id','!=',$id)->take(3)->get();

             $tages = implode(',', $keywords);
             return view("frontend.show_blog",compact("relateds",'title','description','row','tages'));



         }
          public function search(Request $request){
$search=$request['search'];
         $product_id=ProductTranslation::where("title",'like','%'.$search.'%')->
         orwhere("description",'like','%'.$request['search'].'%')

             ->get()->pluck("product_id")->toarray();
$products=Product::wherein("id",$product_id)->get();
			  $title="Search";
 return view('frontend.search',compact('products','search', 'title'));
          }
         public function about(){
        $bio=Bio::first();
			 $title="About Us";
             return view("frontend.about",compact("bio", 'title'));
    }
    public function bio(){
        $bio=Bio::first();
        $teams=Team::get();
        $partenr=Prtener::get();
		$title="About";
             return view("frontend.bio",compact("bio","teams","partenr", 'title'));
    }
    public function story(){
        $stories=Story::get();
$title="Story";
             return view("frontend.story",compact("stories", 'title'));
    }
    public function factory(){
        $factory=Factory::first();
        $about_images=AboutFactoryImage::get();
        $images=CreativeImage::get();
$title="Static Equipment";
             return view("frontend.factory",compact("factory","about_images","images", 'title'));
    }
    public function portfolio(){

			$title="Portfolio";
             return view("frontend.portfolio", compact('title'));
    }
    public function contact_us(){
        $addresses=Address::get();
			$title="Contact Us";
             return view("frontend.contact_us",compact("addresses", 'title'));
    }
     public function post_contact(ContectRequest $request)
		{
			Contact::create([
				"name"    => $request->name,
				"phone"   => $request->phone,
				"email"   => $request->email,
				"message" => $request->message
			]);

			try {

				$message = "From: ".$request->name.
						   " - Email: ".$request->email.
						   " - Phone: ".$request->phone.
						   " - Message: ".$request->message;

				$title = "Contact From Website";

				Mail::to("islam@touch-corp.com")
					->send(new notif($message, $title));

				$clientMessage = "
				Dear {$request->name},

				Thank you for contacting us.

				We have received your message successfully and our team will review it shortly.

				Please wait for our response.

				Best Regards,
				SECad Solutions
				";

				$clientTitle = "We Received Your Message";

				Mail::to($request->email)
					->send(new notif($clientMessage, $clientTitle));

			}
			catch(\Exception $e){

				\Log::error('Mail Error: '.$e->getMessage());

			}

			return back()->with('success', 'Your message has been sent successfully.');
		}

          public function new_comment(CommentRequest $request){
        BlogComment::create([
            "name"=>strip_tags($request['name']??''),
            "comment"=>strip_tags($request['comment']??''),
            "email"=>strip_tags($request['email']??''),
            "blog_id"=>$request['blog_id']??0,
            "comment_id"=>$request['comment_id']??0,

        ]);
return back();
          }
          public function new_request(NewRequest $request){
        RequestProduct::create([
            "name"=>strip_tags($request['name']??''),
            "phone"=>strip_tags($request['phone']??''),
            "email"=>strip_tags($request['email']??''),
            "product_id"=>$request['product_id']??0,
            "notes"=>strip_tags($request['notes']??''),

        ]);
return back();
          }



    public function site_map(){
        $categories=Service::where("parent_id",0)->get();
        $producrs=Product::get();
        $projects=Project::get();
        $blogs=Blog::get();



        return response()->view("index_seo",compact(
"categories","projects","producrs","blogs"
        ))->header('Content-Type', 'text/xml');;
    }
     public function save_subscribe(Request  $request){
        Subscribe::updateorcreate([
            "meal"=>$request['email']
        ]);
         return back();

     }
    
    public function case_studies()
    {
        $caseStudies = \App\Models\CaseStudy::latest()->get();
        $title = app()->getLocale() == 'ar' ? 'دراسات الحالة' : 'Case Studies';
        return view('frontend.case_studies', compact('caseStudies', 'title'));
    }

    public function case_study_details($id = null)
    {
        if ($id) {
            $realId = is_numeric($id) ? $id : decrypt($id);
            $case = \App\Models\CaseStudy::findOrFail($realId);
        } else {
            $case = \App\Models\CaseStudy::latest()->first();
            if (!$case) {
                return redirect()->route('case_studies');
            }
        }

        $title = $case->title;
        return view('frontend.case_study_details', compact('case', 'title'));
    }

}
