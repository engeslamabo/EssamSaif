<?php

use Illuminate\Support\Facades\Route;
//Route::get('show_invoice/{id}','Backend\InvoiceController@show_invoice')->name('show_invoice');
Route::group(['middleware'=>'guest','namespace'=>'Backend'],function() {
    Route::get('/login','usercontroller@login')->name('admin.login');
    Route::post('/login','usercontroller@auth_admin')->name('admin.auth');
    Route::post('/register','usercontroller@register_user')->name('user.register');
    Route::post('/new_password','usercontroller@new_password')->name('new_password');
   Route::get('verify_email','usercontroller@verify_email')->name('verify_email');
    Route::get('/verify_email/{id}/{token}','usercontroller@verify_email_post')->name('verify_email_post');
    Route::get('/rest_password/{id}/{token}','usercontroller@rest_password')->name('rest_password');
 Route::get('/send_verify','usercontroller@send_verify')->name('send_verify');
 Route::post('/send_rest_password','usercontroller@send_rest_password')->name('send_rest_password');



});
Route::group(['middleware'=>'auth','namespace'=>'Backend','prefix'=>'dashboard'],function() {
    Route::get('/logout','usercontroller@logout')->name('admin.logout');
    Route::get('/','Dashboard@dashboard')->name('dashboard');

    Route::get('my_profile','usercontroller@my_profile')->name('my_profile');
    Route::post('save_profile','usercontroller@save_profile')->name('save_profile');
    Route::post('update_image','usercontroller@update_image')->name('update_image');
    Route::get('new_user/{type}','usercontroller@new_user')->name('new_user');




    Route::group(['middleware'=>'active_admin'],function (){
        Route::post('save_image','backendController@editor_upload')->name('save_image');
        Route::resource('settings','settingController');
        Route::resource('services','ServoceController');
        Route::resource('sliders','SliderController');
        Route::resource('products','ProductController');
        Route::resource('productoptions','ProductOptionController');
        Route::resource('productitems','ProductItemController');
        Route::resource('industries', IndustrieController::class);
        Route::resource('bios','BioController');
        Route::resource('teams','TeamController');
        Route::resource('howitworks','HowitworkController');
        Route::resource('prteners','PartenerController');
        Route::resource('stories','StoryController');
        Route::resource('addresses','AddressController');
        Route::resource('factories','FactoryController');
        Route::resource('contacts','ContactController');
        Route::resource('jobs','JobController');
        Route::resource('requetjobs','RequestJobController');
		Route::resource('subscribes','SubscribeControoler');
        Route::resource('projects','ProjectController');
        Route::resource('blogcomments','BlogComentComent');
        Route::resource('blogs','BlogController');
        Route::resource('casestudies', 'CaseStudyController');
        Route::resource('industries', 'IndustryController');
        Route::resource('projectcomments','CommentController');
        Route::resource('testimonials','TestimonialController');
        Route::resource('messages','MessageController');
        Route::resource('users','ProductOptionController');
        Route::resource('users','IndustrieController');
        Route::get("get_request","ProductController@get_request")->name('get_request');
		Route::delete("delete_request/{id}","ProductController@delete_request")->name('delete_request');
        Route::get("general_request","ProductController@general_request")->name('general_request');

    });

});
