<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display courses based on user role.
     */
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return CourseResource::collection($courses);
    }

    /**
     * Store a newly created course.
     */
    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create(
            $request->validated()
        );

        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display a specific course.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return new CourseResource($course);
    }

    /**
     * Update a specific course.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return new CourseResource($course->fresh());
    }

    /**
     * Delete a specific course.
     */
    public function destroy(Course $course): JsonResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return response()->json(null, 204);
    }
}