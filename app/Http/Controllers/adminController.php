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
        $group  =  adminPath('group');
        $group =  str_replace([' '],'',preg_replace('/\-+/',' ',$group));


        if ($post != null) {
            $modulePath = "App\\custom\\" . $group . '\\' . str_replace(' ','',
            Str::title(str_replace('-',' ',Str::singular($post))));


            if (class_exists( $modulePath))
               $this->module = app($modulePath);

        }



    }

    public function admin($group=null,$post=null, $action=null)
    {
        #only a user with admin role can access the admin portal
        $post  = adminPath('post');
        $action  = adminPath('action');
        $group  = adminPath('group');


        $url  =  request()->url();
        if ($post != null && $action == null ) {
            $url =  request()->url();
        }
        if ($post != null && $action != null) {

            $smts =  request()->segments();
            $url = url($smts[0] . '/' . $smts[1] . '/' . $smts[2]);
        }




        $data  = [];
        if ($this->module !== null) {

        if (request()->ajax() && request()->wantsJson())
            return  $this->module->performAction($action, $post);
            else
                $data =  $this->module->performAction();
        }

        return view('dashboard.index')
            ->with("post", $post)
            ->with("requestPost", $post)
            ->with("action", $action)
            ->with("url", $url)
            ->with('group',$group)
            ->with("data", $data);

    }

    public function  handleDeleteRequest($group, $post, $action)
    {
        if ($this->module != null) {
            return   $this->module->performAction();
        }

        return abort(403, __('messages.page.notallowed'));
    }





    public function  handleAjaxRequest($group=null, $post=null, $action=null)
    {

        if ($this->module != null && request()->ajax()) {
            return    $this->module->performAction($action, $post);
        }

      $the_post =   adminPath('group');
        if($this->module == null){
            return response($the_post);
        }

        return abort(403, 'Access denied on this route!');
    }
}


