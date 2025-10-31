<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(){ $this->middleware('auth:sanctum'); }

    public function enroll(Request $r,$courseId){
        $user = $r->user();
        $course = Course::findOrFail($courseId);
        if($course->students()->where('user_id',$user->id)->exists()){
            return response()->json(['message'=>'Already enrolled'],409);
        }
        $course->students()->attach($user->id);
        return response()->json(['message'=>'Enrolled']);
    }

    public function myCourses(Request $r){
        $courses = $r->user()->courses()->with('teacher')->get();
        return CourseResource::collection($courses);
    }
}

