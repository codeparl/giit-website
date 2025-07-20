<?php

namespace App\custom\interfaces;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class ModelManager
{

    protected $model;
    protected  $request;
    protected  $validation;
    protected $notification;
    protected $formRequest =  null;
    protected $dashboard;
    protected $post;
    protected $action;
    protected $imagePath;
    protected $time;
    public  function __construct(Request $request)
    {
        $this->request =  $request;

        $this->dashboard =  adminPath('dashboard');
        $this->post =  adminPath('post');
        $this->action =  adminPath('action');

        if(str_contains($this->post,'-'))
        $post =  str_replace(' ','',Str::title(preg_replace('(\-+)',' ',$this->post)));
       else  $post =  $this->post;

        $postClass   = Str::title(Str::singular($post));
        if($this->post == 'classes')
        $postClass  = 'ClassRoom';

        if ($postClass == 'role')
            $this->model =    app("Spatie\\Permission\\Models\\" . $postClass);
        else{

            if(class_exists("App\\Models\\" . $postClass))
            $this->model =    app("App\\Models\\" . $postClass);
        }



        $class = "App\\Http\\Requests\\" .$postClass."FormRequest";
        if (class_exists($class))
            $this->formRequest = app($class);


        $action  =  '';

            switch ($this->action) {
                case 'delete':
                    $action = 'deleted';
                    break;
                case 'update':
                    $action = 'updated';
                    break;
                case 'store':
                    $action = 'saved';
                    break;
            }

            $this->notification = (object) [
                'title' => 'Successfully ' . $action . ' ' . Str::singular($this->post),
                'message' => '',
                'post' => $this->post,
                'url' => '',
                'error' => false
            ];


        $this->validation = (object) [
            'rules'=>[
                'store'=>[],
                'update'=>[]
            ],
            'data'=>$this->request->all(),
            'messages'=>[]
        ];
        $this->time  =  today()->format('F') . today()->format('Y');
        $this->imagePath  = 'assets/'.$this->post.'/'. $this->time . '/';


    }

    public static function findModelByName($modelName){
            $model = null;
            if(class_exists("App\\Models\\" . $modelName))
            $model =    app("App\\Models\\" . $modelName);
            return $model ;

    }

    	public function store(Request $request)
	{
		// Implement the logic to store data
	}

	public function getAll()
	{
		// Implement the logic to retrieve all data
	}

	public function update(Request $request, $id)
	{
		// Implement the logic to update data by ID
	}

public  function updateMenu($config,$func='top')
    {

       return  updateMenu($config,$func);
    }
}
