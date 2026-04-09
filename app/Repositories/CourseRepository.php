<?php

namespace App\Repositories;

use App\Models\Course;

class CourseRepository
{
    protected $course;
    public function __construct(Course $course)
    {
        $this->course = $course ?? new Course();
    }

    public function getAll()
    {
        // return $this->course->all();
        return $this->course->orderBy("id","desc")->get();
    }

    public function create(array $data)
    {
        return $this->course->create($data);
    }

    public function update(int $id, array $data)
    {
        $course = $this->course->find($id);
        $course->update($data);
        return $course;
    }

    public function destroy(int $id)
    {
        return $this->course->destroy($id);
    }
}