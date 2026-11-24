<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\SubfieldController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\RoadmapController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\CareerOpportunityController;
use App\Http\Controllers\Admin\JobMarketDataController;
use App\Http\Controllers\Admin\CareerStoryController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SeniorExperienceController;
use App\Http\Controllers\Admin\QuizQuestionController;
use App\Http\Controllers\Admin\StudentQuestionController;
use App\Http\Controllers\Admin\FeedbackController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

Route::middleware(['auth', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Major Management
    Route::resource('/admin/majors', MajorController::class)
        ->names('admin.majors');

    // Subfield Management
    Route::resource('/admin/subfields', SubfieldController::class)
        ->names('admin.subfields');

    // Skills Management
    Route::resource('/admin/skills', SkillController::class)
        ->names('admin.skills');

    // Roadmap Management
    Route::resource('/admin/roadmaps', RoadmapController::class)
        ->names('admin.roadmaps');

    // Course Management
    Route::resource('/admin/courses', CourseController::class)
        ->names('admin.courses');

    // Certification Management
    Route::resource('/admin/certifications', CertificationController::class)
        ->names('admin.certifications');

    // Career Opportunities Management
    Route::resource('/admin/career-opportunities', CareerOpportunityController::class)
        ->names('admin.career-opportunities');

    // Job Market Data Management
    Route::resource('/admin/job-market-data', JobMarketDataController::class)
        ->parameters(['job-market-data' => 'jobMarketData'])
        ->names('admin.job-market-data');

    // Career Stories Management
    Route::resource('/admin/career-stories', CareerStoryController::class)
        ->parameters(['career-stories' => 'careerStory'])
        ->names('admin.career-stories');

    // Student Management
    Route::get('/admin/students', [StudentController::class, 'index'])
        ->name('admin.students.index');

    Route::get('/admin/students/{student}/edit', [StudentController::class, 'edit'])
        ->name('admin.students.edit');

    Route::put('/admin/students/{student}', [StudentController::class, 'update'])
        ->name('admin.students.update');

    Route::get('/admin/students/{student}', [StudentController::class, 'show'])
        ->name('admin.students.show');

    Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])
        ->name('admin.students.destroy');

    // Senior Experiences Management
    Route::resource('/admin/senior-experiences', SeniorExperienceController::class)
        ->parameters(['senior-experiences' => 'seniorExperience'])
        ->names('admin.senior-experiences');

    // Quiz Questions Management
    Route::resource('/admin/quiz-questions', QuizQuestionController::class)
        ->parameters(['quiz-questions' => 'quizQuestion'])
        ->names('admin.quiz-questions');

    // Student Questions Management
    Route::resource('/admin/student-questions', StudentQuestionController::class)
        ->parameters(['student-questions' => 'studentQuestion'])
        ->names('admin.student-questions');

    // Feedback Management
    Route::resource('/admin/feedback', FeedbackController::class)
        ->names('admin.feedback');

});
