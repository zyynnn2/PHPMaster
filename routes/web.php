<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentExerciseController;
use App\Http\Controllers\ExerciseSubmissionController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DebuggingController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\FilesController;
use App\Http\Controllers\ProgressController;


use App\Http\Controllers\Admin\ExerciseController as AdminExerciseController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Authentication Pages
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');


/*
|--------------------------------------------------------------------------
| Authentication Actions
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('check.user')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Main Modules
|--------------------------------------------------------------------------
*/

Route::get('/editor', [EditorController::class, 'index'])
    ->middleware('check.user')
    ->name('editor');

Route::get('/chat', function () {
    return view('chat');
})->middleware('check.user')->name('chat');

Route::get('/templates', [TemplateController::class, 'index'])
    ->middleware('check.user')
    ->name('templates');


/*
|--------------------------------------------------------------------------
| Learning - Lessons
|--------------------------------------------------------------------------
*/

Route::get('/lessons', [LessonController::class, 'index'])
    ->name('lessons');

Route::get('/lessons/{lesson}/overview', [LessonController::class, 'overview'])
    ->name('lessons.overview');

Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
    ->name('lessons.show');

Route::post(
    '/lessons/{lesson}/topics/{lessonPage}/complete-reading',
    [LessonController::class, 'completeReading']
)->name('lessons.reading.complete');

Route::post(
    '/lessons/{lesson}/topics/{lessonPage}/quiz',
    [LessonController::class, 'submitQuickQuiz']
)->name('lessons.quick-quiz.submit');

Route::post(
    '/lessons/{lesson}/assessment',
    [LessonController::class, 'submitAssessment']
)->name('lessons.assessment.submit');

Route::post(
    '/lessons/{lesson}/complete',
    [LessonController::class, 'complete']
)->name('lessons.complete');

Route::post(
    '/lessons/{lesson}/topics/{lessonPage}/coding',
    [LessonController::class, 'submitCodingActivity']
)->name('lessons.coding.submit');
/*
|--------------------------------------------------------------------------
| Learning - Student Exercises
|--------------------------------------------------------------------------
*/

Route::get('/exercises', [StudentExerciseController::class, 'index'])
    ->middleware('check.user')
    ->name('exercises');

Route::get('/exercises/{exercise}', [StudentExerciseController::class, 'show'])
    ->middleware('check.user')
    ->name('exercises.show');

Route::post('/exercises/{exercise}/submit', [ExerciseSubmissionController::class, 'store'])
    ->middleware('check.user')
    ->name('exercises.submit');


/*
|--------------------------------------------------------------------------
| Exercise Submissions
|--------------------------------------------------------------------------
*/

Route::get('/submissions/history', [ExerciseSubmissionController::class, 'history'])
    ->middleware('check.user')
    ->name('submissions.history');

Route::get('/submissions/{submission}', [ExerciseSubmissionController::class, 'show'])
    ->middleware('check.user')
    ->name('submissions.show');
Route::delete('/submissions/{submission}', [ExerciseSubmissionController::class, 'destroy'])
    ->middleware('check.user')
->name('submissions.destroy');

/*
|--------------------------------------------------------------------------
| Chat Tutor
|--------------------------------------------------------------------------
*/

Route::post('/chat-tutor', [ChatController::class, 'chat'])
    ->middleware('check.user')
    ->name('chat.tutor');


/*
|--------------------------------------------------------------------------
| Tools - Files
|--------------------------------------------------------------------------
*/

Route::middleware('check.user')->group(function () {

    Route::get('/files', [FilesController::class, 'index'])
        ->name('files');

    Route::get('/files/data', [FilesController::class, 'list'])
        ->name('files.data');

    Route::post('/files', [FilesController::class, 'store'])
        ->name('files.store');

    Route::get('/files/{file}', [FilesController::class, 'show'])
        ->name('files.show');

    Route::put('/files/{file}', [FilesController::class, 'update'])
        ->name('files.update');

    Route::delete('/files/{file}', [FilesController::class, 'destroy'])
        ->name('files.destroy');

});


/*
|--------------------------------------------------------------------------
| Editor Actions
|--------------------------------------------------------------------------
*/

Route::middleware('check.user')->group(function () {

    Route::post('/editor/run', [EditorController::class, 'run'])
        ->name('editor.run');

    Route::post('/editor/analyze', [EditorController::class, 'analyze'])
        ->name('editor.analyze');

    Route::post('/editor/save', [EditorController::class, 'save'])
        ->name('editor.save');

});
Route::post(
    '/editor/check-syntax',
    [EditorController::class, 'checkSyntax']
)->middleware('check.user');

/*
|--------------------------------------------------------------------------
| Debugging
|--------------------------------------------------------------------------
*/

Route::post('/debugging/debug', [DebuggingController::class, 'debug'])
    ->middleware('check.user')
    ->name('debugging.debug');

    Route::get('/debugging', function () {

    return view('debugging');

})->middleware('check.user')->name('debugging');


/*
|--------------------------------------------------------------------------
| Progress
|--------------------------------------------------------------------------
*/

Route::middleware('check.user')->group(function () {

    Route::get('/progress', [ProgressController::class, 'index'])
        ->name('progress');

    Route::get('/progress/data', [ProgressController::class, 'data'])
        ->name('progress.data');

});




/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
|
| All routes in this section require:
| - authenticated user
| - admin role
|
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/templates', [AdminTemplateController::class, 'page'])
        ->name('admin.templates');

    Route::get('/templates/data', [AdminTemplateController::class, 'index'])
        ->name('admin.templates.data');

    Route::post('/templates', [AdminTemplateController::class, 'store'])
        ->name('admin.templates.store');

    Route::get('/templates/{template}', [AdminTemplateController::class, 'show'])
        ->name('admin.templates.show');

    Route::put('/templates/{template}', [AdminTemplateController::class, 'update'])
        ->name('admin.templates.update');

    Route::delete('/templates/{template}', [AdminTemplateController::class, 'destroy'])
        ->name('admin.templates.destroy');
});

   


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Admin Lessons
        |--------------------------------------------------------------------------
        */

        Route::get('/lessons', function () {
            return view('admin.lessons');
        })->name('lessons');

        Route::get('/lessons/data', [AdminLessonController::class, 'index'])
            ->name('lessons.data');

        Route::post('/lessons', [AdminLessonController::class, 'store'])
            ->name('lessons.store');

        Route::get('/lessons/{lesson}', [AdminLessonController::class, 'show'])
            ->name('lessons.show');

        Route::put('/lessons/{lesson}', [AdminLessonController::class, 'update'])
            ->name('lessons.update');

        Route::delete('/lessons/{lesson}', [AdminLessonController::class, 'destroy'])
            ->name('lessons.destroy');

        /*
        |--------------------------------------------------------------------------
        | Admin Exercises
        |--------------------------------------------------------------------------
        */

        Route::get('/exercises', [AdminExerciseController::class, 'page'])
            ->name('exercises');

        Route::get('/exercises/data', [AdminExerciseController::class, 'index'])
            ->name('exercises.data');

        Route::post('/exercises', [AdminExerciseController::class, 'store'])
            ->name('exercises.store');

        Route::get('/exercises/{exercise}', [AdminExerciseController::class, 'show'])
            ->name('exercises.show');

        Route::put('/exercises/{exercise}', [AdminExerciseController::class, 'update'])
            ->name('exercises.update');

        Route::delete('/exercises/{exercise}', [AdminExerciseController::class, 'destroy'])
            ->name('exercises.destroy');

    });
