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
        return $this->course->orderBy("id", "desc")->get();
    }

    public function getById($id)
    {
        return $this->course->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->course->create($data);
    }

    public function update(int $id, array $data)
    {
        $course = $this->getById($id);
        $course->update($data);
        return $course;
    }

    public function destroy(int $id)
    {
        $course = $this->getById($id);
        return $course->delete();
    }
}