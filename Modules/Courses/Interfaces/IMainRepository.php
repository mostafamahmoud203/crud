<?php

namespace Modules\Courses\Interfaces;

use Illuminate\Http\Request;

interface IMainRepository
{
    public function findBy(Request $request);
    public function store($data);
    public function list();
    public function show($id);
    public function update($request, $id);
    public function destroy($id);
}

 