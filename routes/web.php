<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace'=>'Frontend'],function() {
    Route::get('/sitemap.xml', 'HomeController@site_map');
});

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
   function () {
Route::post('file-upload/upload-large-files', 'FileUploadController@uploadLargeFiles')
    ->name('files.upload.large');
Route::get('remove_image', 'FileUploadController@remove_image')
    ->name('remove_image');
Route::group(['namespace'=>'Frontend'],function() {
    Route::get('/', "HomeController@index")->name("home");
    Route::get('/ourproduct', "HomeController@ourproduct")->name('ourproduct');
    Route::get('/solutions/{id}/{slug?}', "HomeController@solutions")->name('solutions');
    Route::get('/services/{id}/{slug?}', "HomeController@services")->name('services');
    Route::get('/products/{id}/{slug?}', "HomeController@products")->name('products');
    Route::get('/product/{id}/{slug?}', "HomeController@show_products")->name('show_products');
    Route::get('/projects', "HomeController@all_projects")->name('all_projects');
    Route::get('/projects/{id}/{slug?}', "HomeController@show_project")->name('show_project');
    Route::get('/blogs', "HomeController@all_blog")->name('all_blog');
    Route::get('/about', "HomeController@about")->name('about');
    Route::get('/bio', "HomeController@bio")->name('bio');
    Route::get('/factory', "HomeController@factory")->name('Static Equipment');
    Route::get('/portfolio', "HomeController@portfolio")->name('portfolio');
    Route::get('/story', "HomeController@story")->name('story');
    Route::get('/contact_us', "HomeController@contact_us")->name('contact_us');
    Route::post('/post_contact', "HomeController@post_contact")->name('post_contact');
    Route::get('/blogs/{id}/{slug?}', "HomeController@show_blog")->name('show_blog');
    Route::post('new_comment', "HomeController@new_comment")->name("new_comment");
    Route::post('new_request', "HomeController@new_request")->name("new_request");
    Route::get('search', "HomeController@search")->name("search");
    Route::get('search_blog/{tag}', "HomeController@search_blog")->name("search_blog");
    Route::post('save_subscribe', "HomeController@save_subscribe")->name("save_subscribe");
    Route::get("all_jobs","HomeController@all_jobs")->name("all_jobs");
    Route::get("show_jobs/{id}/{slug?}","HomeController@show_jobs")->name("show_jobs");
    Route::post('save_job', "HomeController@save_job")->name("save_job");
    // صفحة عرض كل دراسات الحالة
    Route::get('/case-studies', 'HomeController@case_studies')->name('case_studies');
    // صفحة تفاصيل دراسة الحالة الواحدة
    Route::get('/case-studies/details/{id?}', 'HomeController@case_study_details')->name('case_studies.show');
    Route::get('/industries', 'HomeController@industries')->name('industries');
    Route::get('/industries/details/{id}', 'HomeController@industry_details')->name('industry_details');
});
Route::get('404',
function (){
    return view('frontend.404');
}
)->name('404');



});
//Route::fallback(function (){
//    return redirect()->route('404');
//});


Auth::routes();


