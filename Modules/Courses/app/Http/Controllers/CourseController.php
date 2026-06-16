<?php

namespace Modules\Courses\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Courses\Http\Requests\CourseRequest;
use Modules\Courses\Services\CourseService;

class CourseController extends Controller
{
    public function __construct(

        private CourseService $courseService

    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = $this->courseService->index();

        return view('courses::courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses::courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {

        $data = $request->validated();

        $this->courseService->store($data);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $course = $this->courseService->show($id);
        
        return view('courses::courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $course = $this->courseService->show($id);
        return view('courses::courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, $id) {
        
        $data = $request->validated();

        $this->courseService->update($data, $id);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        
        $this->courseService->destroy($id);

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
