<?php
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

// route to display the landing page of the given template
Route::get('/', [PortfolioController::class, 'home'])->name('home');
// route to display the resume page of the given template
Route::get('/resume', [PortfolioController::class, 'resume'])->name('resume');
// route to display the projects page of the given template
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
// route to display the contact page of the given template
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');

// route to display user input form page
Route::get('/user-input-form', [MessageController::class, 'create'])->name('messages.create');
// route to send requested data from submission form to DB
Route::post('/user-input', [MessageController::class, 'store'])->name('messages.store');
// route to 
Route::get('/message/{id}', [MessageController::class, 'show'])->name('messages.show');
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
