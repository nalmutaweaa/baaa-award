<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;

#welcome page
Route::view("/",'welcome');

#register page
Route::get("/register",[SubmissionController::class, 'create']); #show the page to register
Route::post("/register",[SubmissionController::class, 'store']); #send the data to the database 


#admin page
Route::get("/admin",[AdminController::class, 'index']); #show all submissions
Route::get('/admin/submissions/{id}/edit', [AdminController::class, 'edit']);#edit
Route::put('/admin/submissions/{id}', [AdminController::class, 'update']);#update
Route::delete('/admin/submissions/{id}', [AdminController::class, 'destroy']);
Route::get("/admin/open-pdf/{id}",[AdminController::class, 'openPdf']); #open the pdf 
Route::get("/admin/trash",[AdminController::class, 'trash']); #delete submission  
Route::post('admin/submissions/{id}/restore', [AdminController::class, 'restore'])->name('submissions.restore'); #show all deleted submissions

Route::view("/judge",'judge');
