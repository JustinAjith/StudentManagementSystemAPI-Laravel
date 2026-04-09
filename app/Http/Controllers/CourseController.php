<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Repositories\CourseRepository;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected $courseRepo;
    public function __construct(CourseRepository $courseRepo)
    {
        $this->courseRepo = $courseRepo;
    }

    public function getAll()
    {
        $courses = $this->courseRepo->getAll();
        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $course = $this->courseRepo->create($request->all());
        return response()->json($course);
    }

    public function update(Request $request, $id)
    {
        $course = $this->courseRepo->update($id, $request->all());
        return response()->json($course);
    }

    public function destroy($id)
    {
        $course = $this->courseRepo->destroy($id);
        return response()->json($course);
    }
}
