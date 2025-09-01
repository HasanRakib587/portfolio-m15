<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/resume', [ResumeController::class, 'index'])->name('resume');

Route::get('/projects', [ProjectsController::class, 'index'])->name('projects');


Route::get('/privacy', function(){
    return view('privacy');
})->name('privacy');

Route::get('/contact', [ContactController::class, 'index'])
->name('contact');

Route::post('/contact', [ContactController::class, 'submitForm'])
->name('contact.submit');

Route::get('/welcome', [ContactController::class, 'confirmation'])
->name('contact.confirmation');