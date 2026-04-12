<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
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
        return ApiResponse::success($courses, 'Courses fetched successfully.');
    }

    public function store(Request $request)
    {
        $course = $this->courseRepo->create($request->all());
        return ApiResponse::success($course, 'Course created successfully.');
    }

    public function update(Request $request, $id)
    {
        $course = $this->courseRepo->update($id, $request->all());
        return ApiResponse::success($course, 'Course updated successfully.');
    }

    public function destroy($id)
    {
        $course = $this->courseRepo->destroy($id);
        return ApiResponse::success($course, 'Course delete successfully.');
    }
}
