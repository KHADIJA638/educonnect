<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\UserController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);

    Route::get('/courses',[CourseController::class,'index']);
    Route::get('/courses/{id}',[CourseController::class,'show']);

    Route::post('/courses',[CourseController::class,'store'])->middleware('role:teacher|admin');
    Route::put('/courses/{id}',[CourseController::class,'update'])->middleware('role:teacher|admin');
    Route::delete('/courses/{id}',[CourseController::class,'destroy'])->middleware('role:teacher|admin');

    Route::post('/courses/{id}/enroll',[EnrollmentController::class,'enroll'])->middleware('role:student|admin|teacher');
    Route::get('/my-courses',[EnrollmentController::class,'myCourses']);

    Route::middleware('role:admin')->group(function(){
        Route::get('/users',[UserController::class,'index']);
        Route::post('/users',[UserController::class,'store']);
        Route::put('/users/{id}',[UserController::class,'update']);
        Route::delete('/users/{id}',[UserController::class,'destroy']);
    });
});
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
