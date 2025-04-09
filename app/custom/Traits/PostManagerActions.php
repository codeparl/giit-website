<?php

namespace App\custom\Traits;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

trait PostManagerActions
{


    public function updateImage($key = "image", $name = '', $thumbnail=null)
    {

        $time  =  today()->format('F') . today()->format('Y');
        $path  = 'assets/' . $this->post . '/' . $name . $time . '/';
        $image = $path.storeImage($this->request, $key, true, $path,$thumbnail);
        if ($image != null) {
            $imagePath = $this->model->getImagePath($key);
            $thumbnail = $this->model->getThumbnailPath($key);
            $updated =  false;
            $updated =  $this->model->update([$key =>$image]);
            if ($updated) File::delete([$imagePath,$thumbnail]);
        }
        return $image;
    }

    public function storeImage( $name = '', $thumbnail=null, $key = "image")
    {
        $time  =  today()->format('F') . today()->format('Y');
        $path  = 'assets/' . $this->post . '/' . $name . $time . '/';
        $image = $path.storeImage($this->request, $key, true, $path,$thumbnail);

        return $image;
    }

    public function   performAction()
    {

        $data['action'] =  $this->action;
        $postBest =  bestPost();
        if ($this->action == null)
            $data[$postBest] = $this->getAll($this->action, $this->post);

        if (in_array($this->action, ['create', 'edit'])   &&  $this->post == 'users') {
            $data['roles'] =  Role::pluck('name');
            $data['permissions'] = Permission::pluck('name');
        }



        if ($this->action == 'edit' && $this->post !=  'table-builders')
            $data[Str::singular($postBest)] =  $this->model->find($this->request->id);


            if ($this->action == 'edit'   &&  $this->post == 'students') {
                $data[Str::singular($postBest)]->parent = $data[Str::singular($postBest)]->parent;  ;
            }



        if (request()->isMethod('POST')  && $this->action == 'store') {
            //validate form fields and send back the errors
            //if one of them not valid
            Validator::make(
                $this->validation->data,
                $this->validation->rules['store'],
                $this->validation->messages
            )->validate();

            return $this->store($this->action, $this->post);
        }

        if (request()->isMethod('POST')  && $this->action !=  null &&  !in_array($this->action,['store'])){
            return $this->gatewayActions();
        }


        if (request()->isMethod('PATCH')  && $this->action == 'update') {
            //validate form fields and send back the errors
            //if one of them not valid
            Validator::make(
                $this->validation?->data,
                $this->validation?->rules['update'],
                $this->validation?->messages
            )->validate();
            return $this->update($this->action, $this->post);
        }


        if (request()->isMethod('DELETE') && $this->action == 'delete')
            return response()->json(['model' => $this->delete($this->action, $this->post), 'notification' => $this->notification]);

        if (request()->isMethod('GET') && $this->action == 'view')
            return $this->viewModel($this->action, $this->post);

        if (request()->isMethod('GET') && request()->ajax()  && $this->action !=  null &&  !in_array($this->action,['create','edit'])){
            return  $this->gatewayActions();
        }

        if (request()->isMethod('GET') && !request()->ajax()  && $this->action !=  null &&  !in_array($this->action,['create','edit'])){
            return $this->gatewayActions();
        }
        return  $data;
    }


    public function definedPermissions()
    {

    }

    public function  createPermissions($permissions){
        foreach ($permissions as $p){
            Permission::findOrCreate($p);
        }

              return $permissions;
    }


    /**
     * Let's allow the user to delete
     * models from the db except the Role model
     * where the selected role is one of
     * the default roles.
     */
    public function delete()
    {

        if (method_exists($this, 'dontDelete'))
            return  $this->dontDelete($this->action, $this->post);

        $ids  = explode(',', $this->request->ids);
        if (count($ids) > 1)
            $this->notification->title = 'Successfully deleted ' . $this->post;
        else
            $this->notification->title = 'Successfully deleted ' . Str::singular($this->post);

        $deleted = [];
        $notDeleted =  [];
        foreach ($ids as $id) {
            $toDelete  =  $this->model->find($id);
            if ($toDelete !=  null) {
                //Do not delete a default role
                $copy  =  $toDelete;
                if ($this->post == 'roles' && in_array($toDelete->name, config('app.default_roles'))) {
                    array_push($notDeleted, $toDelete->name);
                } elseif ($toDelete->delete()) {
                    array_push($deleted, $id);
                    deleteImageOf($copy);
                } else
                    array_push($notDeleted, $toDelete->name);
            }
        }



        $this->notification->error = false;
        if (count($notDeleted) > 0) {
            $this->notification->error = true;
            $this->notification->title = 'Unable to delete ' . $this->post;
            $this->notification->message
                = 'The following ' . $this->post . ' cannot be deleted: ' . implode(',', $notDeleted);
        }
        $data  = ['deleted' => $deleted, 'notification' => $this->notification];

        return $data;
    }


public static function getMethodName($action,$prefix="run"){

     return  $prefix.preg_replace('/\s+/','',title_case(preg_replace('/\-+/',' ',$action)));

}



public function gatewayActions(){
             $method  = self::getMethodName($this->action);
            if(method_exists($this,$method)){
                return call_user_func( array( $this, $method ));
            }
            return abort(301,__('messages.page.notallowed'));
}

}
