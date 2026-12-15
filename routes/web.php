<?php

use App\Http\Controllers\CollegeFormSubmissionController;
use App\Http\Controllers\CollegePageController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::post('/contact-us', [CollegeFormSubmissionController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

Route::post('/alumni/registration', [CollegeFormSubmissionController::class, 'alumniRegistration'])
    ->middleware('throttle:5,1')
    ->name('alumni.registration.submit');

Route::post('/alumni/feedback', [CollegeFormSubmissionController::class, 'alumniFeedback'])
    ->middleware('throttle:5,1')
    ->name('alumni.feedback.submit');

Route::get('/{slug}', [CollegePageController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('pages.show');
