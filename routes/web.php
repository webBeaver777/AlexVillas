<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ComplexController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertiesController;
use App\Http\Controllers\QuizContactFormController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

/* Captcha refresh */
Route::get('/captcha/refresh', function () {
    return response()->json([
        'captcha' => captcha_src(),
    ]);
});

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/post', function () {
    return view('components.post');
})->name('post');

Route::get('/about', [AboutController::class, 'index'])->name('about.index');
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/complex/{id}', [ComplexController::class, 'show'])->name('complex.show');
Route::get('/properties', [PropertiesController::class, 'index'])->name('properties.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/show/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/send-contact', [ContactFormController::class, 'store'])->name('send.contact');
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');

/* Quizzes */
Route::get('/inst-alexshtefan-ru', [QuizContactFormController::class, 'index'])->name('inst-alexshtefan-ru.index');
Route::post('/inst-alexshtefan-ru', [QuizContactFormController::class, 'store'])->name('inst-alexshtefan-ru.store');
