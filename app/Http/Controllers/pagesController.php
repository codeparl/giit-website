<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class pagesController extends Controller
{


    public function  home(){
        return view('pages.home');
    }


    public function  page(){

        $view  = 'pages.'.basename(request()->path());
        if(View::exists($view))
        return view($view);

        return view('pages.page');

    }
}
