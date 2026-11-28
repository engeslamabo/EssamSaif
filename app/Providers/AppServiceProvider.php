<?php

namespace App\Providers;


use App\Models\Language;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Schema::defaultStringLength('250');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('*', function ($view)
        {
//            if(auth('admin')->user()){
//
//                $all_notifu_admin=notification::where(['show_user'=>0,'to_user_type'=>'admin'])
//                    ->orderby('id','desc')->get();
//                $view->with([
//                    'all_notifu_user'=>$all_notifu_admin
//                    ] );
//            }







        });

        if(Schema::hasTable('settings')){
            view()->share('settings',Setting::first());
        }


    }
}
