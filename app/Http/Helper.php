<?php


if (!function_exists('my_asset')) {

    function my_asset($path){
        return asset(''.$path);
    }
}

function auth_user(){
    if(Auth::guard('admin')->check()){
        return Auth::guard('admin')->user()['id'];
    }
    else{
        if(auth()->user()){
            return auth()->user()->id;
        }
        return 0;
    }
}

function getvidio_id($url){
    parse_str( parse_url( $url, PHP_URL_QUERY ), $my_array_of_vars );
    if(isset($my_array_of_vars['v'])){
        return $my_array_of_vars['v'];
    }
    return "";
}

function auth_type(){
    if(Auth::guard('admin')->check()){
        return 'admin';
    }
    else{
        return 'user';
    }
}

if (!function_exists('getfile')) {
    function getfile($id)

    {
        $file=\App\Models\Upload::find($id);

        $abouts=\App\Models\Setting::first();
        $plac='';
        if(isset($abouts)){
            $plac=\App\Models\Upload::find($abouts['default_image']);
        }

        if(isset($file)&&file_exists(public_path().'/'.$file['file_name'])){

            return my_asset($file['file_name']);

        }elseif (isset($plac['file_name'])&&file_exists(public_path().'/'.$plac['file_name'])){

            return  my_asset($plac['file_name']);
        }else{
            return my_asset('assets/images/placeholder.jpg');
        }
    }

}
if (!function_exists('getfile_name')) {
    function getfile_name($id)

    {
        $file=\App\Models\Upload::find($id);

        $abouts=\App\Models\Setting::first();
        $plac='';
        if(isset($abouts)){
            $plac=\App\Models\Upload::find($abouts['default_image']);
        }

        if(isset($file)&&file_exists(public_path().'/'.$file['file_name'])){

            return $file['file_name'];

        }elseif (isset($plac['file_name'])&&file_exists(public_path().'/'.$plac['file_name'])){

            return  $plac['file_name'];
        }else{
            return 'assets/images/placeholder.jpg';
        }
    }

}
function list_user_message(){
    $messages=\App\Models\Models\Chit::where(['from_user_id'=>auth()->user()['id'],'type_from_user'=>'user',
        'type_to_user'=>'user'])->orwhere(['to_user_id'=>auth()->user()['id'],'type_from_user'=>'user',
        'type_to_user'=>'user'])->orderby('id','desc')->get();

    $array=[];
    $array_id=[];
    foreach ($messages as $message){
        $user['type_auth']='user';
        if($message['from_user_id']==auth()->user()['id']){

            $user=\App\Models\User::where('id',$message['to_user_id'])->first();
            if($message['to_user_id']==0){
                $user=\App\Models\Models\Admin::first();
                $user['type_auth']='admin';
            }
        }else{
            $user=\App\Models\User::where('id',$message['from_user_id'])->first();
            if($message['from_user_id']==0){
                $user=\App\Models\Models\Admin::first();
                $user['type_auth']='admin';
            }

        }

        if(!in_array($user['id'],$array_id)){
            $array[]=$user;
            $array_id[]=$user['id'];

        }

    }

    return $array;
}
function list_admin_message(){
    $messages=\App\Models\Models\Chit::where(['from_user_id'=>0])
        ->orwhere(['to_user_id'=>0])->orderby('id','desc')->get();

    $array=[];
    $array_id=[];
    foreach ($messages as $message){
        if($message['from_user_id']==0){
            $user=\App\Models\User::where('id',$message['to_user_id'])->first();

        }else{
            $user=\App\Models\User::where('id',$message['from_user_id'])->first();
        }

        if(!in_array($user['id'],$array_id)){
            $array[]=$user;
            $array_id[]=$user['id'];

        }

    }

    return $array;
}
function last_message($id){
    $message=\App\Models\Models\Chit::where(['from_user_id'=>auth()->user()['id'],'to_user_id'=>$id])
        ->orwhere(['to_user_id'=>auth()->user()['id'],'from_user_id'=>$id])->orderby('id','desc')
        ->first();
    return $message;

}
function last_message_admin($id){
    $message=\App\Models\Models\Chit::where(['from_user_id'=>0,'to_user_id'=>$id])
        ->orwhere(['to_user_id'=>0,'from_user_id'=>$id])->orderby('id','desc')
        ->first();
    return $message;

}
function count_message(){
    $count=\App\Models\Models\Chit::where(['to_user_id'=>auth()->user()['id'],'show_user'=>0])->count();
    return $count;
}
function count_message_admin(){
    $count=\App\Models\Models\Chit::where(['to_user_id'=>0,'show_user'=>0])->count();
    return $count;
}
function get_option($league_id,$option_id){
    $row=\App\Models\Models\OptionLeague::where(['option_id'=>$option_id,'League_id'=>$league_id])->first();

        return $row['value']??'';

}
function get_optionStadium($stadium,$option_id){
    $row=\App\Models\Models\StadiumOption::where(['option_id'=>$option_id,'stadium_id'=>$stadium])->first();

        return $row['value']??'';

}
function get_CategoryStadium($stadium,$category){
    $row=\App\Models\Models\testStadium::where(['category_id'=>$category,'stadium_id'=>$stadium])->first();

        return $row;

}
function total_rate($stadium){
    $rate=0;
    $row=\App\Models\Models\testStadium::where(['stadium_id'=>$stadium])->get();
    if(count($row)>0){
        $rate=$row->sum('rate')/$row->count();
    }

        return $rate;

}
 function all_lang(){


    $all_lang=LaravelLocalization::getSupportedLocales() ;
   return  $all_lang;
 }





