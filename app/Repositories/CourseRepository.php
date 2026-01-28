<?php

namespace App\Repositories;

use App\Models\Course;

class CourseRepository
{
    protected $course;

    public function __construct(Course $course)
    {
        $this->course = $course;
    }

    public function create(array $data)
    {
        return $this->course->create($data);
    }

    public function update($id, array $data)
    {
        $course = $this->course->findOrFail($id);
        $course->update($data);
        return $course;
    }

    public function delete($id)
    {
        $course = $this->course->findOrFail($id);
        return $course->delete();
    }

    public function createCourseGoals($courseId, array $goals){
        foreach($goals as $goal){
            if($goal){
                Course::create([
                    'course_id' => $courseId,
                    'goal_name' => $goal,
                ]);
            }
        }
    }

}
