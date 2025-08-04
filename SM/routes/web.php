<?php

use App\Http\Controllers\CompetitionStudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolStudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // School Students
    Route::resource('school-students', SchoolStudentController::class);

    // Competition Students
    Route::resource('competition-students', CompetitionStudentController::class);

    // Teachers
    Route::resource('teachers', TeacherController::class);

    // Fees
    Route::post('/fees/submit/{type}/{id}', [FeeController::class, 'submit'])->name('fees.submit');
    Route::get('/fees/history/{type}/{id}', [FeeController::class, 'history'])->name('fees.history');
    Route::get('/fees/calculate/{type}/{id}', [FeeController::class, 'calculate'])->name('fees.calculate');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
