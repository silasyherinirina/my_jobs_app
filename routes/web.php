<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use App\Jobs\TransLateJob;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\NotificationController;


use App\Models\Job;

    Route::get('test', function () {
    $job = Job::first();    
    
    TransLateJob::dispatch($job);

        return 'Done';
    });

   
   Route::view('/', 'home');
   Route::view('/contact', 'contact'); 
   
   Route::resource('jobs', JobController::class);
   Route::get('/applications/{job}/create', [ApplicationController::class, 'create'])
    ->name('applications.create');

   Route::post('/applications/{job}', [ApplicationController::class, 'store'])
    ->name('applications.store');

   Route::get('applications', [ApplicationController::class, 'index'])
    ->middleware('auth')
    ->name('applications.index');

   Route::delete('/applications/{id}', [ApplicationController::class, 'destroy'])
    ->name('applications.destroy');
    

   Route::get('/notifications/{id}/read', [NotificationController::class, 'read']);

   Route::get('/employer/dashboard', [EmployerController::class, 'dashboard'])->middleware('auth')
        ->name('employer.dashboard');
        
    Route::resource('employers', EmployerController::class)->middleware('auth');
  
    
   
   //auth
   Route::get('/register', [RegisteredUserController::class, 'create']);
   Route::post('/register', [RegisteredUserController::class, 'store']);
  
   Route::get('/login', [SessionController::class, 'create'])->name('login');
   Route::post('/login', [SessionController::class, 'store']);
   Route::post('/logout', [SessionController::class, 'destroy']);
   

    
