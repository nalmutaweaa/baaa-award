<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\ScoringController;

#welcome page
Route::view("/", 'welcome');

#register page
Route::get("/register", [SubmissionController::class, 'create']); #show the page to register
Route::post("/register", [SubmissionController::class, 'store']); #send the data to the database
Route::get("/register/thank-you", [SubmissionController::class, 'thankYou']); #confirmation page

#login page
Route::get("/login", [LoginController::class, 'show'])->name('login');
Route::post("/login", [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post("/logout", [LoginController::class, 'logout']);

#admin (only admin after login)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::view("/admin", 'admin.dashboard'); #dashboard
    Route::post("/admin/toggle-submissions", [AdminController::class, 'toggleSubmissions']); #open/close submissions

    #submissions
    Route::get("/admin/submissions", [AdminController::class, 'index']); #show all submissions
    Route::get('/admin/submissions/{id}/edit', [AdminController::class, 'edit']); #edit form
    Route::put('/admin/submissions/{id}', [AdminController::class, 'update']); #save edit
    Route::delete('/admin/submissions/{id}', [AdminController::class, 'destroy']); #move to trash
    Route::get("/admin/open-pdf/{id}", [AdminController::class, 'openPdf']); #open the pdf
    Route::get("/admin/trash", [AdminController::class, 'trash']); #show deleted submissions
    Route::post('/admin/submissions/{id}/restore', [AdminController::class, 'restore']); #restore
    Route::get("/admin/open-presentation/{id}", [AdminController::class, 'openPresentation']); #open presentation pdf


    #judges
    Route::get('/admin/judges', [JudgeController::class, 'index']); #judges page
    Route::post('/admin/judges', [JudgeController::class, 'store']); #add judge
    Route::delete('/admin/judges/{id}', [JudgeController::class, 'destroy']); #delete judge
    Route::post('/admin/assign-panels', [AdminController::class, 'assignPanels']); #send to judges
    Route::get('/admin/results', [AdminController::class, 'results']); #results
    Route::post('/admin/results/export', [AdminController::class, 'exportCsv']); #export selected csv

});

#judge pages (logged in only)
Route::middleware(['auth', 'judge'])->group(function () {
    Route::get('/judge', [ScoringController::class, 'index']); #my submissions
    Route::post('/judge/score/{id}', [ScoringController::class, 'store']); #save score
    Route::get('/judge/presentation/{id}', [ScoringController::class, 'openPresentation']); #open presentation pdf
});