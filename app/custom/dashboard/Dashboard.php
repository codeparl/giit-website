<?php

namespace App\custom\dashboard;

use App\custom\interfaces\ModelManager;
use App\custom\interfaces\PostManager;
use App\custom\Traits\PostManagerActions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class Dashboard extends ModelManager implements PostManager
{
     use PostManagerActions;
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

    public function runUpdateScroll(){

      $data =   loadJson('data');
      $data['marquee'] =  request()->message;
      Storage::disk('local')->put('/json/data.json', json_encode($data,JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT));

      return response()->json(['success'=>true]);

    }
}
