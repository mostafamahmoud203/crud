<?php 

namespace Modules\Courses\Services;

use Modules\Courses\Repositories\CourseRepository;

class CourseService
{
    
   public function __construct(

        private  CourseRepository $courseRepository

    ) {}

    public function index()
    {
        return $this->courseRepository->list();
    }

    public function store($data)
    {
        return $this->courseRepository->store($data);
    }

    public function show($id)
    {
        return $this->courseRepository->show($id);
    }


    public function update($request, $id)
    {
        return $this->courseRepository->update($request, $id);
    }

    public function destroy($id)
    {
        return $this->courseRepository->destroy($id);
    }
}