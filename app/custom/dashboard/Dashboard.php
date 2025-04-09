<?php

namespace App\custom\modules\Control\Schools;

use App\custom\interfaces\ModelManager;
use App\custom\interfaces\PostManager;

use Illuminate\Http\Request;

class Dashboard extends ModelManager implements PostManager
{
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
}
