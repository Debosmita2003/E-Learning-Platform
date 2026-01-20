<?php

use App\Http\Controllers\InstructorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;

// Route::get('/final_quiz', function () {
//     return view('instructor_views.final_quiz');
// });

// Common Routes
// Route::get('/', [UserInfoController::class, 'home'])->name('home');
Route::get('/auth/google/redirect', [UserInfoController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [UserInfoController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/', [UserInfoController::class, 'login'])->name('login');
Route::get('/dashboard', [UserInfoController::class, 'dashboard'])->name('dashboard');
Route::get('/register', [UserInfoController::class, 'register'])->name('register');
Route::get('/profile', [UserInfoController::class, 'profile'])->name('profile');
Route::post('/update_profile', [UserInfoController::class, 'update_profile'])->name('update_profile');
Route::post('/store', [UserInfoController::class, 'store'])->name('store');
Route::post('/login_user', [UserInfoController::class, 'login_user'])->name('login_user');
Route::post('/logout', [UserInfoController::class, 'logout'])->name('logout');


// Instructor Routes
Route::post('/ckeditor_upload', [InstructorController::class, 'ckeditor_upload'])->name('ckeditor_upload');
Route::get('/CourseCreate', [InstructorController::class, 'CourseCreate'])->name('CourseCreate');
Route::post('/create_course', [InstructorController::class, 'create_course'])->name('create_course');
Route::get('/CourseManage/{cid}', [InstructorController::class, 'CourseManage'])->name('CourseManage');
Route::post('/create_chapter/{cid}', [InstructorController::class, 'create_chapter'])->name('create_chapter');
Route::get('/show_manage_chapter/{cid}', [InstructorController::class, 'show_manage_chapter'])->name('show_manage_chapter');
Route::post('/manage_chapter/{cid}', [InstructorController::class, 'manage_chapter'])->name('manage_chapter');
Route::get('/final_quiz/{cid}', [InstructorController::class, 'final_quiz'])->name('final_quiz');
Route::post('/store_final_quiz/{cid}', [InstructorController::class, 'store_final_quiz'])->name('store_final_quiz');
// Route::post('/remove_question', [InstructorController::class, 'remove_question'])->name('remove_question');


// Students Routes
Route::get('/search', [StudentController::class, 'search'])->name('search');
Route::get('/show_courses/{cid}', [StudentController::class, 'show_courses'])->name('show_courses');
Route::get('/course_list', [StudentController::class, 'show_course_list'])->name('course_list');
Route::get('/learner_answer/{cid}/{chid}', [StudentController::class, 'learner_answer'])->name('learner_answer');
Route::post('/store_learner_answer', [StudentController::class, 'store_learner_answer'])->name('store_learner_answer');
Route::post('/enroll/{cid}', [StudentController::class, 'enroll'])->name('enroll');
Route::get('/leader_board', [StudentController::class, 'show_leader_board'])->name('leader_board');
Route::get('/badges', [StudentController::class, 'show_badges'])->name('show_badges');
Route::get('/final_quiz_answer/{cid}', [StudentController::class, 'final_quiz_answer'])->name('final_quiz_answer');
Route::post('/store_final_quiz_answer', [StudentController::class, 'store_final_quiz_answer'])->name('store_final_quiz_answer');
Route::get('/certificates', [StudentController::class, 'show_certificates'])->name('show_certificates');
ROute::get('/payment/{cid}', [StudentController::class, 'payment'])->name('payment');
ROute::post('/make_payment/{cid}', [StudentController::class, 'make_payment'])->name('make_payment');
