<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

use App\Http\Controllers\Admin\QuestionController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SocialAuthController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/quiz/{id}/answer', [UserController::class, 'showQuiz'])->name('quiz.answer');
    Route::post('/quiz/{id}/answer', [UserController::class, 'submitQuiz'])->name('quiz.submit');
    Route::get('/quiz/{id}/result', [UserController::class, 'showResult'])->name('quiz.result');

    Route::get('/quizzes', [UserController::class, 'listQuizzes'])->name('user.quiz.list');

    Route::get('/online-compiler', [UserController::class, 'onlineCompiler'])->name('user.online.compiler');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/loginuser', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin/quiz/{quizId}/questions/{questionId}/edit-json', [QuestionController::class, 'editJson'])->name('admin.quiz.questions.edit-json');


Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [HomeController::class, 'index']);

// Course / Programming Edukasi


Route::get('berita', [App\Http\Controllers\BeritaController::class, 'index']);
Route::get('beritadetail/{id}', [App\Http\Controllers\BeritaController::class, 'detail']);

Route::get('video', [App\Http\Controllers\VideoController::class, 'index']);
Route::get('videodetail/{id}', [App\Http\Controllers\VideoController::class, 'detail']);

Route::get('/course', [CourseController::class, 'index'])->name('course.index');
// Profil User
Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');

    Route::get('/coursetambah', [CourseController::class, 'tambah']);
    Route::post('/coursesimpan', [CourseController::class, 'simpan']);
    Route::delete('/coursehapus', [CourseController::class, 'hapus']);
    Route::get('/course/{id}', [CourseController::class, 'show'])->name('course.show');
    Route::get('/subbab/{id}', [CourseController::class, 'showSubbab'])->name('subbab.show');

    // forum
    Route::get('forum', [App\Http\Controllers\ForumController::class, 'index']);
    Route::get('forumtambah', [App\Http\Controllers\ForumController::class, 'tambah']);
    Route::post('forumsimpan', [App\Http\Controllers\ForumController::class, 'simpan']);
    Route::post('forumhapus/{id}', [App\Http\Controllers\ForumController::class, 'hapus']);
    Route::get('forumdetail/{id}', [App\Http\Controllers\ForumController::class, 'detail']);
    Route::post('forumlike/{id}', [App\Http\Controllers\ForumController::class, 'like']);
    Route::post('forumcomment/{id}', [App\Http\Controllers\ForumController::class, 'comment']);
});
// Auth::routes();

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Programming Edukasi (Courses)
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::get('courses/accept/{id}', [\App\Http\Controllers\Admin\CourseController::class, 'accept']);

    // Subbab nested under courses
    Route::prefix('courses/{course}')->name('courses.subbabs.')->group(function () {
        // Removed nested subbab routes
    });

    // Independent subbab resource routes
    Route::resource('subbabs', \App\Http\Controllers\Admin\SubbabController::class);
    // Quiz
    Route::resource('quiz', \App\Http\Controllers\Admin\QuizController::class);

    Route::get('quiz/{quiz}/respondents', [\App\Http\Controllers\Admin\QuizController::class, 'showRespondents'])->name('quiz.respondents');

    // Questions nested under quiz
    Route::resource('quiz.questions', \App\Http\Controllers\Admin\QuestionController::class);

    // Answers nested under questions
    Route::resource('quiz.questions.answers', \App\Http\Controllers\Admin\AnswerController::class);

    Route::get('quiz/{quiz}/answers/{user}', [\App\Http\Controllers\Admin\QuizController::class, 'showUserAnswers'])->name('quiz.answers.show');
    Route::delete('quiz/{quiz}/answers/{user}', [\App\Http\Controllers\Admin\QuizController::class, 'destroyUserAnswers'])->name('quiz.answers.destroy');

    // User
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    // berita
    Route::get('berita', [\App\Http\Controllers\Admin\BeritaController::class, 'index']);
    Route::get('beritatambah', [\App\Http\Controllers\Admin\BeritaController::class, 'tambah']);
    Route::post('beritasimpan', [\App\Http\Controllers\Admin\BeritaController::class, 'simpan']);
    Route::get('beritaedit/{id}', [\App\Http\Controllers\Admin\BeritaController::class, 'edit']);
    Route::post('beritaupdate/{id}', [\App\Http\Controllers\Admin\BeritaController::class, 'update']);
    Route::delete('beritahapus/{id}', [\App\Http\Controllers\Admin\BeritaController::class, 'destroy']);

    // video
    Route::get('video', [\App\Http\Controllers\Admin\VideoController::class, 'index']);
    Route::get('videotambah', [\App\Http\Controllers\Admin\VideoController::class, 'tambah']);
    Route::post('videosimpan', [\App\Http\Controllers\Admin\VideoController::class, 'simpan']);
    Route::get('videoedit/{id}', [\App\Http\Controllers\Admin\VideoController::class, 'edit']);
    Route::post('videoupdate/{id}', [\App\Http\Controllers\Admin\VideoController::class, 'update']);
    Route::delete('videohapus/{id}', [\App\Http\Controllers\Admin\VideoController::class, 'destroy']);

    // Logout
    Route::post('logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');
});
