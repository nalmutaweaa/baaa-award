<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;

#welcome page
Route::view("/",'welcome');

#register page
Route::get("/register",[SubmissionController::class, 'create']); #show the page to register
Route::post("/register",[SubmissionController::class, 'store']); #send the data to the database 


Route::view("/admin",'admin');
Route::view("/judge",'judge');
