<?php
namespace App\custom\interfaces;

use Illuminate\Http\Request;

interface PostManager{

    public function store(Request $request);
    public function getAll();
    public function update(Request $request, $id);







}
