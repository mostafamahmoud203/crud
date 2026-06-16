<?php

namespace Modules\Courses\Repositories;

use Modules\Courses\Interfaces\IMainRepository;

use Illuminate\Http\Request;
use Modules\Courses\Models\Course;

class CourseRepository implements IMainRepository
{


    public function list()
    {
        return Course::paginate(10);
    }


    /**
     * @param $data
     */
    public function store($data)
    {
        return Course::create($data);
    }

    /**
     * @param $id
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model|null
     */
    public function show($id)
    {
        return Course::find($id);
    }

    /**
     * @param      $request
     * @param null $id
     */
    public function update($request, $id = null)
    {
        
        return Course::where('id', $id)->update($request);
    }

    /**
     * @param $id
     * @return mixed
     */
    public function destroy($id)
    {
         
        return Course::where('id', $id)->delete();
    }

    /**
     * @param $field
     * @param $value
     * @return mixed
     */
    public function findBy($field)
    {
 
    }
}