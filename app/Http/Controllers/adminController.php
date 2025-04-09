<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
class adminController extends Controller
{
    private $module =  null;
    public function __construct()
    {

        $post  =  adminPath('post');
        $dashboard  =  adminPath('dashboard');
        $dashboard =  str_replace([' '],'',str::title(preg_replace('/\-+/',' ',$dashboard)));


        if ($post != null) {
            $modulePath = "App\\custom\\" . $dashboard . '\\' . str_replace(' ','',Str::title(str_replace('-',' ',$post))) . '\\';


            if($post !== 'miscellaneous'){
                if(str_contains($post,'-')){
                    $post =  str_replace([' '],'',Str::title(Str::singular(preg_replace('(\-+)',' ',$post))));

                }
                else    $post = Str::title(Str::singular($post));
            }



            $modulePath .=  $post;
            if (class_exists( $modulePath))
               $this->module = app($modulePath);


        }

    }

    public function admin($dashboard=null, $post=null, $action=null)
    {
        #only a user with admin role can access the admin portal
        $post  = adminPath('post');
        $action  = adminPath('action');
        $dashboard  = adminPath('dashboard');

        $url  =  request()->url();
        if ($post != null && $action == null && $dashboard ==  null) {
            $url =  request()->url();
        }
        if ($post != null && $action != null) {

            $smts =  request()->segments();
            $url = url($smts[0] . '/' . $smts[1] . '/' . $smts[2]);
        }




        $data  = [];
        if ($this->module !== null) {

            if (request()->ajax() && request()->wantsJson() && !in_array( $action,['create','edit']))
             return  $this->module->performAction($action, $post);

            else
                $data =  $this->module->performAction();
        }

        return view('dashboard.index')
            ->with("post", $post)
            ->with("requestPost", $post)
            ->with("action", $action)
            ->with("dashboard", $dashboard)
            ->with("url", $url)
            ->with("data", $data);

    }




    public function  handleDeleteRequest($dashboard, $post)
    {
        if ($this->module != null) {
            return   $this->module->performAction();
        }

        return abort(403, __('messages.page.notallowed'));
    }





    public function  handleAjaxRequest($dashboard, $post, $action)
    {
        if ($this->module != null && request()->ajax()) {
            return   $this->module->performAction();
        }
        return abort(403, 'Access denied on this route!');
    }
}


