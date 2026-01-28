<?php

namespace App\Services;

use App\Repositories\CourseRepository;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CourseService
{
    protected $courseRepository;

    public function __construct(CourseRepository $courseRepository)
    {
        $this->courseRepository = $courseRepository;
    }

    public function saveCourse($data, $file = null)
    {
        $saveData = [
            'instructor_id' => Auth::user()->id,
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'] ?? null,
            'course_name' => $data['course_name'],
            'course_name_slug' => $data['course_name_slug'],
            'course_title' => $data['course_title'],
            'description' => $data['description'],
            'video_url' => $data['video_url'],
            'label' => $data['label'] ?? null,
            'resources' => $data['resources'] ?? null,
            'certificate' => $data['certificate'] ?? null,
            'selling_price' => $data['selling_price'] ?? null,
            'discount_price' => $data['discount_price'] ?? null,
            'prerequisites' => $data['prerequisites'] ?? null,
            'bestseller' => $data['bestseller'] ?? 'no',
            'featured' => $data['featured'] ?? 'no',
            'highestrated' => $data['highestrated'] ?? 'no',
            'status' => 1,
            'created_at' => Carbon::now(),
        ];

        if ($file !== null) {
            try {
                $fileClassName = get_class($file);
                // Ensure it is an UploadedFile
                if ($fileClassName === 'Illuminate\Http\UploadedFile' && $file->isValid()) {
                    $filename = date('YmdHi') . $file->getClientOriginalName();
                    $destinationPath = public_path('upload/course/thumbnail');
                    
                    if (!file_exists($destinationPath)) {
                        @mkdir($destinationPath, 0755, true);
                    }
                    
                    $file->move($destinationPath, $filename);
                    $saveData['course_image'] = 'upload/course/thumbnail/' . $filename;
                }
            } catch (\Throwable $e) {
                // Silently fail upload if something goes wrong to prevent crash
            }
        }

        if (isset($data['course_goal'])) {
            $saveData['course_goals'] = implode(',', $data['course_goal']);
        }

        return $this->courseRepository->create($saveData);
    }

    public function updateCourse($id, $data, $file = null)
    {
        $saveData = [
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'] ?? null,
            'course_name' => $data['course_name'],
            'course_name_slug' => $data['course_name_slug'],
            'course_title' => $data['course_title'],
            'description' => $data['description'],
            'video_url' => $data['video_url'],
            'label' => $data['label'] ?? null,
            'resources' => $data['resources'] ?? null,
            'certificate' => $data['certificate'] ?? null,
            'selling_price' => $data['selling_price'] ?? null,
            'discount_price' => $data['discount_price'] ?? null,
            'prerequisites' => $data['prerequisites'] ?? null,
            'bestseller' => $data['bestseller'] ?? 'no',
            'featured' => $data['featured'] ?? 'no',
            'highestrated' => $data['highestrated'] ?? 'no',
            'status' => 1,
            'updated_at' => Carbon::now(),
        ];

        if ($file !== null) {
            try {
                 $fileClassName = get_class($file);
                 // Ensure it is an UploadedFile
                 if ($fileClassName === 'Illuminate\Http\UploadedFile' && $file->isValid()) {
                    $filename = date('YmdHi') . $file->getClientOriginalName();
                    $destinationPath = public_path('upload/course/thumbnail');
                    
                    if (!file_exists($destinationPath)) {
                        @mkdir($destinationPath, 0755, true);
                    }
                    
                    $file->move($destinationPath, $filename);
                    $saveData['course_image'] = 'upload/course/thumbnail/' . $filename;
                    
                    // Ideally, delete the old image here if needed
                 }
            } catch (\Throwable $e) {
                // Silently fail upload
            }
        }

        if (isset($data['course_goal'])) {
            $saveData['course_goals'] = implode(',', $data['course_goal']);
        } else {
            $saveData['course_goals'] = null;
        }

        return $this->courseRepository->update($id, $saveData);
    }

    public function deleteCourse($id)
    {
        $course = \App\Models\Course::findOrFail($id);
        
        if ($course->course_image && file_exists(public_path($course->course_image))) {
            @unlink(public_path($course->course_image));
        }

        return $this->courseRepository->delete($id);
    }

    public function createCourseGoals($courseId, array $goals){
        return $this->courseRepository->createCourseGoals($courseId, $goals);
        
    }
}
